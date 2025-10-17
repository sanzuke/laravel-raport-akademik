<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $permissions = [
            'manage students',
            'manage subjects',
            'manage scores',
            'view reports',
        ];

        foreach ($permissions as $p) {
            Permission::firstOrCreate(['name' => $p]);
        }

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $guru  = Role::firstOrCreate(['name' => 'guru']);
        $ortu  = Role::firstOrCreate(['name' => 'ortu']);

        $admin->givePermissionTo(Permission::all());
        $guru->givePermissionTo(['manage scores', 'view reports']);
        $ortu->givePermissionTo(['view reports']);
    }
}
