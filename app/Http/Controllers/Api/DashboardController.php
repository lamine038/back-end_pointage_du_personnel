<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pointage;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get dashboard data for admin/manager
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if (!in_array($user->role, ['admin', 'manager'])) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        if (!$user->entreprise_id) {
            return response()->json(['message' => 'Aucune entreprise associée'], 400);
        }

        $today = Carbon::today();

        // Employés présents aujourd'hui (ont pointé l'arrivée mais pas le départ)
        $presents = User::where('entreprise_id', $user->entreprise_id)
            ->where('role', 'employee')
            ->whereHas('pointages', function ($query) use ($today) {
                $query->where('type', 'arrivee')
                    ->whereDate('heure', $today);
            })
            ->whereDoesntHave('pointages', function ($query) use ($today) {
                $query->where('type', 'depart')
                    ->whereDate('heure', $today);
            })
            ->with(['pointages' => function ($query) use ($today) {
                $query->whereDate('heure', $today);
            }])
            ->get();

        // Employés absents
        $absents = User::where('entreprise_id', $user->entreprise_id)
            ->where('role', 'employee')
            ->whereDoesntHave('pointages', function ($query) use ($today) {
                $query->where('type', 'arrivee')
                    ->whereDate('heure', $today);
            })
            ->get();

        // Retards aujourd'hui
        $retards = Pointage::whereHas('user', function ($query) use ($user) {
                $query->where('entreprise_id', $user->entreprise_id);
            })
            ->where('type', 'arrivee')
            ->where('is_late', true)
            ->whereDate('heure', $today)
            ->with('user')
            ->get();

        // Statistiques du jour
        $stats = [
            'total_employes' => User::where('entreprise_id', $user->entreprise_id)
                ->where('role', 'employee')
                ->count(),
            'presents' => $presents->count(),
            'absents' => $absents->count(),
            'retards' => $retards->count(),
        ];

        return response()->json([
            'stats' => $stats,
            'presents' => $presents,
            'absents' => $absents,
            'retards' => $retards,
        ]);
    }

    /**
     * Get daily report
     */
    public function dailyReport(Request $request)
    {
        $user = $request->user();

        if (!in_array($user->role, ['admin', 'manager'])) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $date = $request->date ? Carbon::parse($request->date) : Carbon::today();

        $pointages = Pointage::whereHas('user', function ($query) use ($user) {
                $query->where('entreprise_id', $user->entreprise_id);
            })
            ->whereDate('heure', $date)
            ->with(['user', 'site'])
            ->orderBy('heure', 'asc')
            ->get();

        // Grouper par utilisateur
        $report = $pointages->groupBy('user_id')->map(function ($userPointages) {
            $user = $userPointages->first()->user;
            $arrivee = $userPointages->where('type', 'arrivee')->first();
            $depart = $userPointages->where('type', 'depart')->first();

            $heuresTravaillees = null;
            if ($arrivee && $depart) {
                $minutes = $arrivee->heure->diffInMinutes($depart->heure);
                $heures = floor($minutes / 60);
                $mins = $minutes % 60;
                $heuresTravaillees = $heures . 'h' . $mins . 'min';
            }

            return [
                'user' => $user,
                'arrivee' => $arrivee,
                'depart' => $depart,
                'heures_travaillees' => $heuresTravaillees,
                'is_late' => $arrivee ? $arrivee->is_late : false,
            ];
        })->values();

        return response()->json([
            'date' => $date->format('Y-m-d'),
            'report' => $report,
        ]);
    }
}

