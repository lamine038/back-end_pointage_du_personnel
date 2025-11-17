<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pointage;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PointageController extends Controller
{
    /**
     * Create a new pointage (arrivée or départ)
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'site_id' => 'required|exists:sites,id',
            'type' => 'required|in:arrivee,depart',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'qr_code' => 'nullable|string', // Pour validation QR code
        ]);

        $site = Site::findOrFail($request->site_id);

        // Vérifier si c'est un pointage QR Code ou GPS
        if ($request->qr_code) {
            // Nettoyer le code QR (supprimer les espaces)
            $scannedCode = trim($request->qr_code);
            
            // Vérifier si le code scanné ressemble à une date (protection supplémentaire)
            if (preg_match('/\d{4}-\d{2}-\d{2}/', $scannedCode)) {
                return response()->json([
                    'message' => 'QR Code invalide. Le code scanné ressemble à une date. Veuillez scanner le QR code du site affiché dans l\'application.',
                ], 400);
            }
            
            // Validation QR Code - comparer avec le code du site
            if ($site->qr_code_path !== $scannedCode) {
                return response()->json([
                    'message' => 'QR Code invalide. Le code scanné ne correspond pas au site sélectionné.',
                    'debug' => [
                        'scanned' => substr($scannedCode, 0, 50) . (strlen($scannedCode) > 50 ? '...' : ''),
                        'expected' => substr($site->qr_code_path ?? '', 0, 50) . (strlen($site->qr_code_path ?? '') > 50 ? '...' : ''),
                    ]
                ], 400);
            }
        } else {
            // Validation GPS
            if ($request->latitude && $request->longitude) {
                $distance = $this->calculateDistance(
                    $request->latitude,
                    $request->longitude,
                    $site->latitude,
                    $site->longitude
                );

                if ($distance > $site->radius) {
                    return response()->json([
                        'message' => 'Vous êtes trop loin du site. Distance: ' . round($distance, 2) . 'm'
                    ], 400);
                }
            }
        }

        // Vérifier si l'utilisateur a déjà pointé aujourd'hui pour ce type
        $today = Carbon::today();
        $existingPointage = Pointage::where('user_id', $user->id)
            ->where('site_id', $request->site_id)
            ->where('type', $request->type)
            ->whereDate('heure', $today)
            ->first();

        if ($existingPointage) {
            return response()->json([
                'message' => 'Vous avez déjà pointé ' . ($request->type === 'arrivee' ? 'l\'arrivée' : 'le départ') . ' aujourd\'hui'
            ], 400);
        }

        // Calculer si l'utilisateur est en retard (pour arrivée uniquement)
        $isLate = false;
        if ($request->type === 'arrivee') {
            try {
                $heureArrivee = $user->entreprise->heure_arrivee ?? '09:00:00';
                
                // S'assurer que $heureArrivee est bien une heure (format HH:MM:SS)
                // Si c'est un objet Time, le convertir en string
                if (is_object($heureArrivee)) {
                    $heureArrivee = $heureArrivee->format('H:i:s');
                }
                
                // Vérifier que c'est bien une heure et non une date
                if (!preg_match('/^\d{2}:\d{2}:\d{2}$/', $heureArrivee)) {
                    // Si ce n'est pas une heure valide, utiliser la valeur par défaut
                    $heureArrivee = '09:00:00';
                }
                
                $heureArriveeCarbon = Carbon::parse($today->format('Y-m-d') . ' ' . $heureArrivee);
                $now = Carbon::now();
                
                if ($now->gt($heureArriveeCarbon)) {
                    $minutesLate = $now->diffInMinutes($heureArriveeCarbon);
                    $tolerance = $user->entreprise->tolerance_retard ?? 15;
                    $isLate = $minutesLate > $tolerance;
                }
            } catch (\Exception $e) {
                // En cas d'erreur de parsing, on ne considère pas comme en retard
                \Log::error('Erreur lors du calcul du retard: ' . $e->getMessage());
                $isLate = false;
            }
        }

        $pointage = Pointage::create([
            'user_id' => $user->id,
            'site_id' => $request->site_id,
            'type' => $request->type,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'heure' => Carbon::now(),
            'is_late' => $isLate,
        ]);

        return response()->json([
            'message' => 'Pointage enregistré avec succès',
            'pointage' => $pointage->load('site'),
        ], 201);
    }

    /**
     * Get pointages for the authenticated user
     * For employees: only their own pointages
     * For managers/admins: all pointages of their team (entreprise)
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Si c'est un manager ou admin, voir les pointages de toute l'équipe
        if (in_array($user->role, ['manager', 'admin']) && $user->entreprise_id) {
            $query = Pointage::whereHas('user', function ($q) use ($user) {
                    $q->where('entreprise_id', $user->entreprise_id)
                      ->where('role', 'employee');
                })
                ->with(['site', 'user'])
                ->orderBy('heure', 'desc');
        } else {
            // Pour les employés, seulement leurs propres pointages
            $query = Pointage::where('user_id', $user->id)
                ->with('site')
                ->orderBy('heure', 'desc');
        }

        if ($request->date) {
            $query->whereDate('heure', $request->date);
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }

        $pointages = $query->paginate(20);

        return response()->json($pointages);
    }

    /**
     * Get today's pointages for the authenticated user
     * For employees: only their own pointages
     * For managers/admins: only their own pointages (for personal dashboard)
     */
    public function today(Request $request)
    {
        $user = $request->user();
        
        $today = Carbon::today();
        // Pour tous les utilisateurs, on montre seulement leurs propres pointages du jour
        // (pour le dashboard personnel sur la page d'accueil)
        $pointages = Pointage::where('user_id', $user->id)
            ->whereDate('heure', $today)
            ->with('site')
            ->orderBy('heure', 'asc')
            ->get();

        $arrivee = $pointages->where('type', 'arrivee')->first();
        $depart = $pointages->where('type', 'depart')->first();

        $heuresTravaillees = null;
        if ($arrivee && $depart) {
            $heuresTravaillees = $arrivee->heure->diffInHours($depart->heure);
            $minutesTravaillees = $arrivee->heure->diffInMinutes($depart->heure) % 60;
            $heuresTravaillees = $heuresTravaillees . 'h' . $minutesTravaillees . 'min';
        }

        return response()->json([
            'arrivee' => $arrivee,
            'depart' => $depart,
            'heures_travaillees' => $heuresTravaillees,
            'is_late' => $arrivee ? $arrivee->is_late : false,
        ]);
    }

    /**
     * Calculate distance between two coordinates (Haversine formula)
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // meters

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}

