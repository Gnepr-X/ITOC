<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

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
     * Afficher le formulaire de création.
     */
    public function create()
    {
        $employees = Employee::where('statut', 'actif')
            ->whereDoesntHave('user')
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        $roles = [
            'IT Manager',
            'Technicien IT',
            'Gestionnaire de parc',
            'Consultation',
        ];

        return view('admin.users.create', compact('employees', 'roles'));
    }

    /**
     * Enregistrer un nouvel utilisateur.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'confirmed',
                Password::defaults(),
            ],
            'employee_id' => ['nullable', 'integer'],
            'role' => [
                'required',
                Rule::in([
                    'IT Manager',
                    'Technicien IT',
                    'Gestionnaire de parc',
                    'Consultation',
                ]),
            ],
            'actif' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated) {
            $employeeId = $validated['employee_id'] ?? null;

            if ($employeeId !== null) {
                $employee = Employee::whereKey($employeeId)
                    ->lockForUpdate()
                    ->first();

                if (
                    !$employee ||
                    $employee->statut !== 'actif' ||
                    $employee->user()->exists()
                ) {
                    throw ValidationException::withMessages([
                        'employee_id' => 'Cet employé est indisponible ou possède déjà un compte utilisateur.',
                    ]);
                }
            }

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'employee_id' => $employeeId,
                'actif' => $validated['actif'] ?? true,
            ]);

            $user->assignRole($validated['role']);
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Le compte utilisateur a été créé avec succès.');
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