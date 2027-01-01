<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Reserva;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        
        // Crear permisos
        $permissions = [
            'view reservations',
            'create reservations',
            'edit reservations',
            'delete reservations',
            'publish reservations',
        ];

        // Continuar con el tutorial 
        // https://qadrlabs.com/post/laravel-13-role-based-access-control-with-spatie-permission-and-middleware-attributes#step-1-create-project 

        // Nombre del permiso -> qué permisos tiene
        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Admin: full access
        Role::create(['name' => 'admin'])
            ->givePermissionTo(Permission::all());

        // Editor: can view, create, edit, and publish
        Role::create(['name' => 'editor'])
            ->givePermissionTo([
                'view reservations',
                'create reservations',
                'edit reservations',
                'publish reservations',
            ]);

        // Viewer: can only view
        Role::create(['name' => 'viewer'])
            ->givePermissionTo(['view reservations']);

        // Create test users
        User::create([
            'name' => 'Admin',
            'surname' => 'User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ])->assignRole('admin');

        User::create([
            'name' => 'Editor',
            'surname' => 'User',
            'email' => 'editor@example.com',
            'password' => bcrypt('password'),
        ])->assignRole('editor');

        User::create([
            'name' => 'Viewer',
            'surname' => 'User',
            'email' => 'viewer@example.com',
            'password' => bcrypt('password'),
        ])->assignRole('viewer');
    }
}
