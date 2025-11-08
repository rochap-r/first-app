<?php

namespace App\Providers;

use App\Models\Role;
use App\Models\User;
use App\Models\Config;
use App\Models\Permission;
use Native\Laravel\Facades\Window;
use Illuminate\Support\Facades\App;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Native\Laravel\Contracts\ProvidesPhpIni;

class NativeAppServiceProvider implements ProvidesPhpIni
{
    /**
     * Executed once the native application has been booted.
     * Use this method to open windows, register global shortcuts, etc.
     */


    public function boot(): void
    {
        // Ta fenêtre NativePHP
        Window::open()
            ->width(800)
            ->height(600)
            ->title('TaskApp')
            ->showDevTools(false);

        try {
            // Vérifie que la table existe
            if (Schema::hasTable('configs') && !Config::where('key', 'seeded')->exists()) {

                // Reset cache des permissions
                app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

                // Liste des permissions
                $permissions = [
                    'tasks.index',
                    'tasks.create',
                    'tasks.edit',
                    'tasks.destroy',
                    'tasks.store',
                    'tasks.update',
                    'categories.index',
                    'categories.create',
                    'categories.edit',
                    'categories.destroy',
                    'categories.store',
                    'categories.update',
                    'users.index',
                    'users.create',
                    'users.edit',
                    'users.destroy',
                    'users.store',
                    'users.update',
                    'roles.index',
                    'roles.create',
                    'roles.edit',
                    'roles.destroy',
                    'roles.store',
                    'roles.update',
                ];

                foreach ($permissions as $permission) {
                    Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
                }

                // Roles
                $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
                $managerRole = Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'web']);
                $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);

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

                // Admin user
                $adminUser = User::firstOrCreate(
                    ['email' => 'rodriguechot@gmail.com'],
                    ['name' => 'Administrator', 'password' => bcrypt('password')]
                );

                $adminUser->assignRole($adminRole);
                $adminUser->role_id = $adminRole->id;
                $adminUser->save();

                // Autres users
                $regularUsers = User::where('email', '!=', 'rodriguechot@gmail.com')->get();
                foreach ($regularUsers as $user) {
                    $user->assignRole($userRole);
                }

                // Marque la DB comme seedée
                Config::create(['key' => 'seeded', 'value' => 'true']);
            }
        } catch (\Throwable $e) {
            logger()->error('Erreur setup permissions/roles/admin : ' . $e->getMessage());
        }
    }

    /**
     * Return an array of php.ini directives to be set.
     */
    public function phpIni(): array
    {
        return [];
    }
}
