<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Permissions de lecture seule
        $lecture = [
            'sites.view',
            'ressources.view',
            'equipements.view',
            'attributions.view',
            'restitutions.view',
            'stocks.view',
            'acces-wifis.view',
            'cameras.view',
            'alarmes.view',
            'interventions.view',
            'missions.view',
            'mission-depenses.view',
        ];

        // IT Manager : gestion complÃƒÂ¨te
        $itManager = [
            'sites.view', 'sites.create', 'sites.update', 'sites.delete',
            'ressources.view', 'ressources.create', 'ressources.update', 'ressources.delete',
            'equipements.view', 'equipements.create', 'equipements.update', 'equipements.delete',
            'attributions.view', 'attributions.create', 'attributions.update', 'attributions.delete',
            'restitutions.view', 'restitutions.create', 'restitutions.update', 'restitutions.delete',
            'stocks.view', 'stocks.create', 'stocks.update', 'stocks.delete',
            'acces-wifis.view', 'acces-wifis.create', 'acces-wifis.update', 'acces-wifis.delete',
            'cameras.view', 'cameras.create', 'cameras.update', 'cameras.delete',
            'alarmes.view', 'alarmes.create', 'alarmes.update', 'alarmes.delete',
            'interventions.view', 'interventions.create', 'interventions.update', 'interventions.delete',
            'missions.view', 'missions.create', 'missions.update', 'missions.delete', 'missions.approve',
            'mission-depenses.view', 'mission-depenses.create',
            'mission-depenses.update', 'mission-depenses.delete',
	    'departments.view', 'departments.create', 'departments.update',
        ];

        // Technicien IT : interventions, missions et crÃƒÂ©ation des dÃƒÂ©penses
        $technicien = array_merge(
            $lecture,
            [
                'interventions.create',
                'interventions.update',
                'missions.create',
                'missions.update',
                'mission-depenses.create',
            ]
        );

        // Gestionnaire de parc : gestion sans suppression
        $gestionnaireParc = array_merge(
            $lecture,
            [
                'equipements.create',
                'equipements.update',
                'attributions.create',
                'attributions.update',
                'restitutions.create',
                'restitutions.update',
                'stocks.create',
                'stocks.update',
            ]
        );

        // Consultation : lecture seule
        $consultation = $lecture;

        $roles = [
            'IT Manager' => $itManager,
            'Technicien IT' => $technicien,
            'Gestionnaire de parc' => $gestionnaireParc,
            'Consultation' => $consultation,
        ];

        foreach ($roles as $roleName => $permissionNames) {
            $role = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);

            $permissions = Permission::where('guard_name', 'web')
                ->whereIn('name', $permissionNames)
                ->get();

            $missing = array_diff(
                $permissionNames,
                $permissions->pluck('name')->all()
            );

            if (!empty($missing)) {
                throw new \RuntimeException(
                    "Permissions manquantes pour {$roleName} : "
                    . implode(', ', $missing)
                );
            }

            $role->syncPermissions($permissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
