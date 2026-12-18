<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Afficher la liste des comptes utilisateurs.
     */
    public function index()
    {
        $users = User::with('employee')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Activer ou désactiver un compte utilisateur.
     */
    public function toggleStatus(User $user)
    {
        // Empêcher la désactivation du compte Super Admin.
        if ($user->hasRole('Super Admin')) {
            return back()->withErrors([
                'user' => 'Le compte Super Admin ne peut pas être désactivé.',
            ]);
        }

        $user->update([
            'actif' => ! $user->actif,
        ]);

        $message = $user->actif
            ? 'Compte utilisateur activé.'
            : 'Compte utilisateur désactivé.';

        return back()->with('success', $message);
    }
}