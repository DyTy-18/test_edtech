<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Permisos
        $permissions = [
            'ver-usuarios',
            'crear-usuarios',
            'editar-usuarios',
            'eliminar-usuarios',
            'ver-cursos',
            'crear-cursos',
            'editar-cursos',
            'eliminar-cursos',
            'ver-reportes',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Rol Admin - acceso total
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions($permissions);

        // Rol Moderador - puede ver y editar, no eliminar ni gestionar usuarios
        $moderador = Role::firstOrCreate(['name' => 'moderador']);
        $moderador->syncPermissions([
            'ver-usuarios',
            'ver-cursos',
            'crear-cursos',
            'editar-cursos',
            'ver-reportes',
        ]);

        // Rol Estudiante - solo ver cursos
        $estudiante = Role::firstOrCreate(['name' => 'estudiante']);
        $estudiante->syncPermissions([
            'ver-cursos',
        ]);

        // Usuario admin de prueba
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
            ]
        );
        $adminUser->assignRole('admin');

        // Usuario moderador de prueba
        $modUser = User::firstOrCreate(
            ['email' => 'moderador@example.com'],
            [
                'name' => 'Moderador',
                'password' => Hash::make('password'),
            ]
        );
        $modUser->assignRole('moderador');

        // Usuario estudiante de prueba
        $estUser = User::firstOrCreate(
            ['email' => 'estudiante@example.com'],
            [
                'name' => 'Estudiante',
                'password' => Hash::make('password'),
            ]
        );
        $estUser->assignRole('estudiante');

        $this->call(PruebaSeeder::class);
    }
}
