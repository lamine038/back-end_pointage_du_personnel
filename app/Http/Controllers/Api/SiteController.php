<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class SiteController extends Controller
{
    /**
     * Get all sites for the authenticated user's entreprise
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        if (!$user->entreprise_id) {
            return response()->json(['message' => 'Aucune entreprise associée'], 400);
        }

        $sites = Site::where('entreprise_id', $user->entreprise_id)->get();

        return response()->json($sites);
    }

    /**
     * Get a specific site
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();
        
        $site = Site::where('entreprise_id', $user->entreprise_id)
            ->findOrFail($id);

        return response()->json($site);
    }

    /**
     * Create a new site (admin/manager only)
     */
    public function store(Request $request)
    {
        $user = $request->user();

        if (!in_array($user->role, ['admin', 'manager'])) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $request->validate([
            'nom' => 'required|string|max:255',
            'adresse' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'radius' => 'nullable|integer|min:10|max:1000',
        ]);

        if (!$user->entreprise_id) {
            return response()->json(['message' => 'Aucune entreprise associée'], 400);
        }

        // Générer un QR code unique
        $qrCodeValue = Str::random(32);
        $qrCodePath = 'qr_codes/' . $qrCodeValue . '.png';
        
        // Créer le répertoire si nécessaire
        if (!file_exists(storage_path('app/public/qr_codes'))) {
            mkdir(storage_path('app/public/qr_codes'), 0755, true);
        }

        // Générer le QR code (nécessite simple-qrcode package)
        // Pour l'instant, on stocke juste la valeur
        // QrCode::format('png')->size(200)->generate($qrCodeValue, storage_path('app/public/' . $qrCodePath));

        $site = Site::create([
            'entreprise_id' => $user->entreprise_id,
            'nom' => $request->nom,
            'adresse' => $request->adresse,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'radius' => $request->radius ?? 50,
            'qr_code_path' => $qrCodeValue, // On stocke la valeur pour l'instant
        ]);

        return response()->json([
            'message' => 'Site créé avec succès',
            'site' => $site,
            'qr_code_value' => $qrCodeValue, // Pour l'app mobile
        ], 201);
    }

    /**
     * Update a site (admin/manager only)
     */
    public function update(Request $request, $id)
    {
        $user = $request->user();

        if (!in_array($user->role, ['admin', 'manager'])) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $site = Site::where('entreprise_id', $user->entreprise_id)
            ->findOrFail($id);

        $request->validate([
            'nom' => 'sometimes|string|max:255',
            'adresse' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'radius' => 'nullable|integer|min:10|max:1000',
        ]);

        $site->update($request->only(['nom', 'adresse', 'latitude', 'longitude', 'radius']));

        return response()->json([
            'message' => 'Site mis à jour avec succès',
            'site' => $site,
        ]);
    }

    /**
     * Delete a site (admin/manager only)
     */
    public function destroy(Request $request, $id)
    {
        $user = $request->user();

        if (!in_array($user->role, ['admin', 'manager'])) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $site = Site::where('entreprise_id', $user->entreprise_id)
            ->findOrFail($id);

        $site->delete();

        return response()->json(['message' => 'Site supprimé avec succès']);
    }
}

