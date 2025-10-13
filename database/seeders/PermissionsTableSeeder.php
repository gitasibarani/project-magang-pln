<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // permission for categories
        Permission::create(['name' => 'categories.index']);
        Permission::create(['name' => 'categories.create']);
        Permission::create(['name' => 'categories.edit']);
        Permission::create(['name' => 'categories.delete']);

        // permission for products
        Permission::create(['name' => 'products.index']);
        Permission::create(['name' => 'products.create']);
        Permission::create(['name' => 'products.edit']);
        Permission::create(['name' => 'products.delete']);
        Permission::create(['name' => 'products.print']);

        // permission for locations
        Permission::create(['name' => 'locations.index']);
        Permission::create(['name' => 'locations.create']);
        Permission::create(['name' => 'locations.edit']);
        Permission::create(['name' => 'locations.delete']);

        // permission for repairs
        Permission::create(['name' => 'repairs.index']);
        Permission::create(['name' => 'repairs.create']);
        Permission::create(['name' => 'repairs.edit']);
        Permission::create(['name' => 'repairs.delete']);

        // permission for roles
        Permission::create(['name' => 'roles.index']);
        Permission::create(['name' => 'roles.create']);
        Permission::create(['name' => 'roles.edit']);
        Permission::create(['name' => 'roles.delete']);

        // permission for settings
        Permission::create(['name' => 'settings.index']);
        Permission::create(['name' => 'settings.create']);
        Permission::create(['name' => 'settings.edit']);
        Permission::create(['name' => 'settings.delete']);

        // permission for disposals
        Permission::create(['name' => 'disposals.index']);
        Permission::create(['name' => 'disposals.create']);
        Permission::create(['name' => 'disposals.edit']);
        Permission::create(['name' => 'disposals.delete']);

        // permission for employees
        Permission::create(['name' => 'employees.index']);
        Permission::create(['name' => 'employees.create']);
        Permission::create(['name' => 'employees.edit']);
        Permission::create(['name' => 'employees.delete']);

        // permission for permissions
        Permission::create(['name' => 'permissions.index']);

        // permission for users
        Permission::create(['name' => 'users.index']);
        Permission::create(['name' => 'users.create']);
        Permission::create(['name' => 'users.edit']);
        Permission::create(['name' => 'users.delete']);

        // permission for perpanjangan
        Permission::create(['name' => 'perpanjangan.index']);
        Permission::create(['name' => 'perpanjangan.create']);
        Permission::create(['name' => 'perpanjangan.edit']);
        Permission::create(['name' => 'perpanjangan.show']);
        Permission::create(['name' => 'perpanjangan.delete']);

        // permission for report
        Permission::create(['name' => 'reports.index']);

    }
}
