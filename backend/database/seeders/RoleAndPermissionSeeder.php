<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    public function run()
    {
        // Сброс кеша прав
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Права для работы с постами
        Permission::create(['name' => 'create posts']);
        Permission::create(['name' => 'update any posts']);
        Permission::create(['name' => 'update own posts']);
        Permission::create(['name' => 'delete any posts']);
        Permission::create(['name' => 'delete own posts']);

        // Права для работы с пользователями
        Permission::create(['name' => 'create users']);
        Permission::create(['name' => 'update users']);
        Permission::create(['name' => 'delete users']);

        // Права для доступа к страницам
        Permission::create(['name' => 'access dashboard']);
        Permission::create(['name' => 'access post create page']);
        Permission::create(['name' => 'access post page']);
        Permission::create(['name' => 'access all pages']);

        // Создание ролей назначение прав
        Role::create(['name' => 'admin'])
            ->givePermissionTo([
                'create posts',
                'update any posts',
                'delete any posts',
                'create users',
                'delete users',
                'access all pages',
            ]);
        Role::create(['name' => 'creator'])
            ->givePermissionTo([
                'create posts',
                'update own posts',
                'delete own posts',
                'access dashboard',
                'access post create page',
                'access post page',
            ]);
    }
}
