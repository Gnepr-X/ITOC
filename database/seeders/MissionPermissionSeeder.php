<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class MissionPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Gestion des missions
            'missions.view',
            'missions.create',
            'missions.update',
            'missions.delete',

            // Validation des missions
            'missions.approve',

            // Gestion des dépenses
            'mission-depenses.view',
            'mission-depenses.create',
            'mission-depenses.update',
            'mission-depenses.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}