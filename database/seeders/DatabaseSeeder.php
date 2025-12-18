<?php

namespace Database\Seeders;

use App\Models\Alerta;
use App\Models\Estado;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::create(["name" => "admin", "email" => "admin@admin.com", "password" => "12345678"]);
        $ciudadano = User::create(["name" => "user", "email" => "user@user.com", "password" => "12345678"]);

        Estado::create(["descripcion" => "Peligro", "color" => "#801414"]);
        Estado::create(["descripcion" => "Precaución", "color" => "#69700C"]);
        Estado::create(["descripcion" => "Solucionado", "color" => "#0C7013"]);
        Alerta::create([
            "descripcion" => "Bache en la calle",
            "direccion" => "Avenida Saturnino Murillo",
            "latitud" => -21.444936,
            "longitud" => -65.722479,
            "foto" => "bache.jpg",
            "fecha" => "2025-12-31",
            "user_id" => 1,
            "estado_id" => 2
        ]);
        Alerta::create([
            "descripcion" => "Derrumbe",
            "direccion" => "Avenida San Juan",
            "latitud" => -21.446895,
            "longitud" => -65.713268,
            "foto" => "derrumbe.jpg",
            "fecha" => "2025-12-31",
            "user_id" => 1,
            "estado_id" => 1
        ]);
        Alerta::create([
            "descripcion" => "Derrumbe",
            "direccion" => "Avenida San Juan",
            "latitud" => -21.451279,
            "longitud" => -65.712753,
            "foto" => "derrumbe2.jpg",
            "fecha" => "2025-12-31",
            "user_id" => 2,
            "estado_id" => 3
        ]);
        $roleAdmin = Role::create(["name" => "admin"]);
        $roleCiudadano = Role::create(["name" => "ciudadano"]);

        Permission::create(["name" => "alerta.index"]);
        Permission::create(["name" => "alerta.edit"]);
        Permission::create(["name" => "alerta.create"]);
        Permission::create(["name" => "alerta.delete"]);

        Permission::create(["name" => "estado.index"]);
        Permission::create(["name" => "estado.create"]);
        Permission::create(["name" => "estado.edit"]);
        Permission::create(["name" => "estado.delete"]);

        Permission::create(["name" => "user.index"]);
        Permission::create(["name" => "user.create"]);
        Permission::create(["name" => "user.edit"]);
        Permission::create(["name" => "user.delete"]);

        Permission::create(["name" => "role.index"]);
        Permission::create(["name" => "role.create"]);
        Permission::create(["name" => "role.edit"]);
        Permission::create(["name" => "role.delete"]);

        /*Algo raro pasó hoy, sin esta línea de código, los permisos no se sicronizan
        Creo que se debe a la cache, por decirlo de alguna forma, cuando se crea el permiso no se puede
        asignar éste a un rol de forma inmediata*/
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $roleAdmin->syncPermissions([
            "alerta.index", "alerta.create", "alerta.edit", "alerta.delete",
            "estado.index", "estado.create", "estado.edit", "estado.delete",
            "user.index", "user.create", "user.edit", "user.delete",
            "role.index", "role.create", "role.edit", "role.delete",
        ]);

        $admin->syncRoles(["admin"]);

        $roleCiudadano->syncPermissions([
            "alerta.index", "alerta.create", "alerta.edit", "alerta.delete",
        ]);

        $ciudadano->syncRoles(["ciudadano"]);


    }
}
