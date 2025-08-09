<?php

namespace Database\Seeders;

use App\Models\AccessModuleModel;
use App\Models\RolePermissionModel;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AccessSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userAdmin = [
            'id' => 1,
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'), // $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
            'is_verified' => true,
        ];

        $userAdmin = User::create($userAdmin);

        $rolePermissions = [
            'U-SUP-001' => [
                'name' => 'Super Admin'
            ],
            'U-ADM-001' => [
                'name' => 'Admin'
            ],
            'U-USR-001' => [
                'name' => 'User'
            ]
        ];

        foreach ($rolePermissions as $code => $permission) {
            RolePermissionModel::insert([
                'code' => $code,
                'name' => $permission['name'],
                'created_at' => now(),
                'created_by_id' => 1
            ]);
        }

        $userAdmin->role_permission_id = 1;
        $userAdmin->save();

        $accessModule = [
            'M-USR-PER' => [
                'name' => 'User Personal Information',
                'role_permission_ids' => json_encode([1, 2, 3]),
                'is_enabled' => json_encode([1, 2, 3]),
                'allow_view' => json_encode([1, 2, 3]),
                'allow_update' => json_encode([1, 2]),
                'allow_delete' => json_encode([1]),
                'allow_create' => json_encode([1, 2, 3]),
            ],
            'M-USR-CON' => [
                'name' => 'User Contact Information',
                'role_permission_ids' => json_encode([1, 2, 3]),
                'is_enabled' => json_encode([1, 2, 3]),
                'allow_view' => json_encode([1, 2, 3]),
                'allow_update' => json_encode([1, 2]),
                'allow_delete' => json_encode([1]),
                'allow_create' => json_encode([1, 2, 3]),
            ],
            'M-ENR-USR' => [
                'name' => 'Enroll Assign User',
                'role_permission_ids' => json_encode([1, 2, 3]),
                'is_enabled' => json_encode([1, 2, 3]),
                'allow_update' => json_encode([1]),
                'allow_delete' => json_encode([1]),
                'allow_create' => json_encode([1, 2, 3]),
            ],
        ];

        foreach ($accessModule as $code => $module) {
            AccessModuleModel::insert([
                'code' => $code,
                'name' => $module['name'],
                'role_permission_ids' => $module['role_permission_ids'],
                'is_enabled' => $module['is_enabled'],
                'allow_view' => $module['allow_view'] ?? null,
                'allow_update' => $module['allow_update'],
                'allow_delete' => $module['allow_delete'],
                'allow_create' => $module['allow_create'],
                'created_at' => now(),
                'created_by_id' => 1,
                'updated_at' => now(),
                'updated_by_id' => 1
            ]);
        }
    }
}
