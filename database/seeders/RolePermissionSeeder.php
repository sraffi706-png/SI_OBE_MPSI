<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'view profil lulusan',
            'create profil lulusan',
            'edit profil lulusan',
            'delete profil lulusan',
            'view cpl',
            'create cpl',
            'edit cpl',
            'delete cpl',
            'view mapping cpl-pl',
            'edit mapping cpl-pl',
            'view bahan kajian',
            'create bahan kajian',
            'edit bahan kajian',
            'delete bahan kajian',
            'view mapping cpl-bk',
            'edit mapping cpl-bk',
            'view mata kuliah',
            'create mata kuliah',
            'edit mata kuliah',
            'delete mata kuliah',
            'view cpmk',
            'create cpmk',
            'edit cpmk',
            'delete cpmk',
            'view dokumen',
            'generate dokumen',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $timKurikulumRole = Role::firstOrCreate(['name' => 'Tim Kurikulum', 'guard_name' => 'web']);
        $dosenRole = Role::firstOrCreate(['name' => 'Dosen', 'guard_name' => 'web']);
        $mahasiswaRole = Role::firstOrCreate(['name' => 'Mahasiswa', 'guard_name' => 'web']);

        // Assign permissions to roles
        $adminRole->givePermissionTo(Permission::all());

        $timKurikulumRole->givePermissionTo([
            'view profil lulusan',
            'create profil lulusan',
            'edit profil lulusan',
            'delete profil lulusan',
            'view cpl',
            'create cpl',
            'edit cpl',
            'delete cpl',
            'view mapping cpl-pl',
            'edit mapping cpl-pl',
            'view bahan kajian',
            'create bahan kajian',
            'edit bahan kajian',
            'delete bahan kajian',
            'view mapping cpl-bk',
            'edit mapping cpl-bk',
            'view mata kuliah',
            'create mata kuliah',
            'edit mata kuliah',
            'delete mata kuliah',
            'view cpmk',
            'create cpmk',
            'edit cpmk',
            'delete cpmk',
            'view dokumen',
            'generate dokumen',
        ]);

        $dosenRole->givePermissionTo([
            'view profil lulusan',
            'view cpl',
            'view cpmk',
            'view dokumen',
        ]);

        $mahasiswaRole->givePermissionTo([
            'view dokumen',
        ]);

        // Assign Admin role to first user
        $user = User::first();
        if ($user) {
            $user->assignRole($adminRole);
        }
    }
}