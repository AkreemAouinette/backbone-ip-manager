<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Liste des utilisateurs
     */
    public function index()
    {
        $users = User::latest()->paginate(10);

        return view('users.index', compact('users'));
    }

    /**
     * Formulaire d'ajout
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Enregistrer un utilisateur
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'role' => [
            'required',
            'in:admin,ingenieur,technicien,consultation'
        ],
        'password' => [
            'required',
            'confirmed',
            'min:8'
        ],
    ]);

    User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'role' => $validated['role'],
        'password' => bcrypt($validated['password']),
    ]);

    return redirect()
        ->route('users.index')
        ->with('success', 'Utilisateur ajouté avec succès.');
}
    /**
     * Formulaire de modification
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Modifier un utilisateur
     */
    public function update(Request $request, User $user)
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => [
            'required',
            'email',
            'max:255',
            'unique:users,email,' . $user->id
        ],
        'role' => [
            'required',
            'in:admin,ingenieur,technicien,consultation'
        ],
    ]);

    $user->update($validated);

    return redirect()
        ->route('users.index')
        ->with('success', 'Utilisateur modifié avec succès.');
}
    /**
     * Supprimer un utilisateur
     */
    public function destroy(User $user)
{
    // Empêcher un administrateur de supprimer son propre compte
    if (auth()->id() === $user->id) {
        return redirect()
            ->route('users.index')
            ->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
    }

    $user->delete();

    return redirect()
        ->route('users.index')
        ->with('success', 'Utilisateur supprimé avec succès.');
}
}
