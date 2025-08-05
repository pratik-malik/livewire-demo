<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminWithPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@mail.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('Admin@123'),
                'email_verified_at' => now()
            ]
        );

        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'sanctum']);

        $permissions = ['product-module', 'product-create', 'user-module', 'roles-module', 'permission-module'];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'sanctum',
            ]);
        }

        $adminRole->syncPermissions(Permission::where('guard_name', 'sanctum')->get());
        $admin->assignRole($adminRole);

        // Create manager role
        $managerRole = Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'sanctum']);

        // Assign only selected permissions
        $managerPermissions = ['product-module', 'product-create'];
        $managerRole->syncPermissions(
            Permission::whereIn('name', $managerPermissions)->where('guard_name', 'sanctum')->get()
        );
    }
}
