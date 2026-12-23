<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
     * Afficher les rôles et leurs permissions.
     */
    public function index()
    {
        $roles = Role::with('permissions')
            ->where('guard_name', 'web')
            ->orderBy('id')
            ->get();

        $modules = [
            'sites' => 'Sites',
            'ressources' => 'Ressources humaines',
            'equipements' => 'Équipements',
            'attributions' => 'Attributions',
            'restitutions' => 'Restitutions',
            'stocks' => 'Stocks',
            'acces-wifis' => 'Accès Wi-Fi',
            'cameras' => 'Caméras',
            'alarmes' => 'Alarmes',
            'interventions' => 'Interventions',
            'missions' => 'Missions',
            'mission-depenses' => 'Dépenses de mission',
        ];

        $actions = [
            'view' => 'Consultation',
            'create' => 'Création',
            'update' => 'Modification',
            'delete' => 'Suppression',
            'approve' => 'Validation',
            'password.view' => 'Consultation des mots de passe Wi-Fi',
        ];

        return view('admin.roles.index', compact(
            'roles',
            'modules',
            'actions'
        ));
    }

    /**
     * Enregistrer les permissions d'un rôle fonctionnel.
     */
    public function update(Request $request, int $role)
    {
        $roleModel = Role::where('guard_name', 'web')
            ->findOrFail($role);

        abort_if($roleModel->name === 'Super Admin', 403);

        $validated = $request->validate([
            'permission_ids' => ['nullable', 'array'],
            'permission_ids.*' => [
                'integer',
                Rule::exists('permissions', 'id')->where(
                    fn ($query) => $query
                        ->where('guard_name', 'web')
                        ->where('name', '!=', 'acces-wifis.password.view')
                ),
            ],
        ]);

        DB::transaction(function () use ($roleModel, $validated) {
            $permissionIds = $validated['permission_ids'] ?? [];

            $permissions = Permission::where('guard_name', 'web')
                ->where('name', '!=', 'acces-wifis.password.view')
                ->whereIn('id', $permissionIds)
                ->get();

            $roleModel->syncPermissions($permissions);
        });

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Les permissions du rôle ont été mises à jour.');
    }
}