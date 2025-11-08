<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions for tasks
        $permissions = [
            // Task permissions
            'tasks.index',
            'tasks.create',
            'tasks.edit',
            'tasks.destroy',
            'tasks.store',
            'tasks.update',

            // Category permissions
            'categories.index',
            'categories.create',
            'categories.edit',
            'categories.destroy',
            'categories.store',
            'categories.update',

            // User permissions
            'users.index',
            'users.create',
            'users.edit',
            'users.destroy',
            'users.store',
            'users.update',

            // Role permissions
            'roles.index',
            'roles.create',
            'roles.edit',
            'roles.destroy',
            'roles.store',
            'roles.update',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // Create roles
        $adminRole = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $managerRole = Role::create(['name' => 'manager', 'guard_name' => 'web']);
        $userRole = Role::create(['name' => 'user', 'guard_name' => 'web']);

        // Assign permissions to roles
        $adminRole->givePermissionTo(Permission::all());

        $managerRole->givePermissionTo([
            'tasks.index',
            'tasks.create',
            'tasks.edit',
            'tasks.store',
            'tasks.update',
            'categories.index',
            'categories.create',
            'categories.edit',
            'categories.store',
            'categories.update',
        ]);

        $userRole->givePermissionTo([
            'tasks.index',
            'tasks.create',
            'tasks.edit',
            'tasks.store',
            'tasks.update',
        ]);

        // Create admin user if not exists
        $adminUser = User::firstOrCreate(
            ['email' => 'rodriguechot@gmail.com'],
            [
                'name' => 'Administrator',
                'password' => bcrypt('password'),
            ]
        );

        // Assign admin role
        $adminUser->assignRole($adminRole);
        $adminUser->role_id = $adminRole->id;
        $adminUser->save();

        // Assign user role to all other users
        $regularUsers = User::where('email', '!=', 'rodriguechot@gmail.com')->get();
        foreach ($regularUsers as $user) {
            $user->assignRole($userRole);
        }
    }
}
