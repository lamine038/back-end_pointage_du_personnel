<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Entreprise;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EntrepriseController extends Controller
{
    /**
     * Get entreprise info
     */
    public function show(Request $request)
    {
        $user = $request->user();
        
        if (!$user->entreprise_id) {
            return response()->json(['message' => 'Aucune entreprise associée'], 400);
        }

        $entreprise = Entreprise::with('sites')->findOrFail($user->entreprise_id);

        return response()->json($entreprise);
    }

    /**
     * Update entreprise (admin only)
     */
    public function update(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'admin') {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        if (!$user->entreprise_id) {
            return response()->json(['message' => 'Aucune entreprise associée'], 400);
        }

        $entreprise = Entreprise::findOrFail($user->entreprise_id);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'adresse' => 'nullable|string',
            'heure_arrivee' => 'sometimes|date_format:H:i',
            'tolerance_retard' => 'sometimes|integer|min:0|max:120',
        ]);

        $entreprise->update($request->only(['name', 'adresse', 'heure_arrivee', 'tolerance_retard']));

        return response()->json([
            'message' => 'Entreprise mise à jour avec succès',
            'entreprise' => $entreprise,
        ]);
    }

    /**
     * Get all employees (admin/manager only)
     */
    public function employees(Request $request)
    {
        $user = $request->user();

        if (!in_array($user->role, ['admin', 'manager'])) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        if (!$user->entreprise_id) {
            return response()->json(['message' => 'Aucune entreprise associée'], 400);
        }

        $employees = User::where('entreprise_id', $user->entreprise_id)
            ->where('role', 'employee')
            ->get();

        return response()->json($employees);
    }

    /**
     * Add a new employee (admin/manager only)
     */
    public function addEmployee(Request $request)
    {
        $user = $request->user();

        if (!in_array($user->role, ['admin', 'manager'])) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        if (!$user->entreprise_id) {
            return response()->json(['message' => 'Aucune entreprise associée'], 400);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:users',
            'phone' => 'nullable|string|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $employee = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'entreprise_id' => $user->entreprise_id,
            'role' => 'employee',
        ]);

        return response()->json([
            'message' => 'Employé ajouté avec succès',
            'employee' => $employee,
        ], 201);
    }

    /**
     * Update an employee (admin/manager only)
     */
    public function updateEmployee(Request $request, $id)
    {
        $user = $request->user();

        if (!in_array($user->role, ['admin', 'manager'])) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $employee = User::where('entreprise_id', $user->entreprise_id)
            ->where('role', 'employee')
            ->findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $id,
            'phone' => 'sometimes|string|unique:users,phone,' . $id,
            'password' => 'sometimes|string|min:8',
        ]);

        $data = $request->only(['name', 'email', 'phone']);
        
        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $employee->update($data);

        return response()->json([
            'message' => 'Employé mis à jour avec succès',
            'employee' => $employee,
        ]);
    }

    /**
     * Delete an employee (admin/manager only)
     */
    public function deleteEmployee(Request $request, $id)
    {
        $user = $request->user();

        if (!in_array($user->role, ['admin', 'manager'])) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $employee = User::where('entreprise_id', $user->entreprise_id)
            ->where('role', 'employee')
            ->findOrFail($id);

        $employee->delete();

        return response()->json(['message' => 'Employé supprimé avec succès']);
    }
}

