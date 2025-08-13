<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //permissions dashboard
        Permission::create(['name' => 'dashboard.index', 'guard_name' => 'web']);
        Permission::create(['name' => 'dashboard.status', 'guard_name' => 'web']);
        Permission::create(['name' => 'dashboard.qty', 'guard_name' => 'web']);

        //permission users
        Permission::create(['name' => 'users.index', 'guard_name' => 'web']);
        Permission::create(['name' => 'users.create', 'guard_name' => 'web']);
        Permission::create(['name' => 'users.edit', 'guard_name' => 'web']);
        Permission::create(['name' => 'users.delete', 'guard_name' => 'web']);

        //permission roles
        Permission::create(['name' => 'roles.index', 'guard_name' => 'web']);
        Permission::create(['name' => 'roles.create', 'guard_name' => 'web']);
        Permission::create(['name' => 'roles.edit', 'guard_name' => 'web']);
        Permission::create(['name' => 'roles.delete', 'guard_name' => 'web']);

        //permission permissions
        Permission::create(['name' => 'permissions.index', 'guard_name' => 'web']);

        //permission jenis_barang
        Permission::create(['name' => 'jenis_barang.index', 'guard_name' => 'web']);
        Permission::create(['name' => 'jenis_barang.create', 'guard_name' => 'web']);
        Permission::create(['name' => 'jenis_barang.edit', 'guard_name' => 'web']);
        Permission::create(['name' => 'jenis_barang.delete', 'guard_name' => 'web']);

        //permission asal_barang
        Permission::create(['name' => 'asal_barang.index', 'guard_name' => 'web']);
        Permission::create(['name' => 'asal_barang.create', 'guard_name' => 'web']);
        Permission::create(['name' => 'asal_barang.edit', 'guard_name' => 'web']);
        Permission::create(['name' => 'asal_barang.delete', 'guard_name' => 'web']);

        //permission vendor
        Permission::create(['name' => 'vendor.index', 'guard_name' => 'web']);
        Permission::create(['name' => 'vendor.create', 'guard_name' => 'web']);
        Permission::create(['name' => 'vendor.edit', 'guard_name' => 'web']);
        Permission::create(['name' => 'vendor.delete', 'guard_name' => 'web']);

        //permission posisi
        Permission::create(['name' => 'posisi.index', 'guard_name' => 'web']);
        Permission::create(['name' => 'posisi.create', 'guard_name' => 'web']);
        Permission::create(['name' => 'posisi.edit', 'guard_name' => 'web']);
        Permission::create(['name' => 'posisi.delete', 'guard_name' => 'web']);
    }
}
