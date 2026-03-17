<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\LaravelPermission\PermissionRegistrar;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Reset cached roles and permissions
       
 
        // ── Define all permissions grouped by module ──────────────────────────
        $permissions = [
            // Applications
            'applications.view', 'applications.create', 'applications.edit',
            'applications.delete', 'applications.approve', 'applications.reject',
 
            // News
            'news.view', 'news.create', 'news.edit', 'news.delete',
 
            // Gallery
            'gallery.view', 'gallery.create', 'gallery.edit', 'gallery.delete',
 
            // Events
            'events.view', 'events.create', 'events.edit', 'events.delete',
 
            // Users
            'users.view', 'users.create', 'users.edit', 'users.delete',
 
            // Roles & Permissions
            'roles.view', 'roles.create', 'roles.edit', 'roles.delete',
            'permissions.view', 'permissions.create', 'permissions.edit', 'permissions.delete',
 
            // Dashboard
            'dashboard.admin', 'dashboard.student',
        ];
 
        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }
 
        // ── Create Roles & Assign Permissions ─────────────────────────────────
 
        // Super Admin — all permissions
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());
 
        // Admin — most permissions except roles/permissions management
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions([
            'applications.view','applications.create','applications.edit',
            'applications.delete','applications.approve','applications.reject',
            'news.view','news.create','news.edit','news.delete',
            'gallery.view','gallery.create','gallery.edit','gallery.delete',
            'events.view','events.create','events.edit','events.delete',
            'users.view',
            'dashboard.admin',
        ]);
 
        // Staff — view and limited edit
        $staff = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);
        $staff->syncPermissions([
            'applications.view','applications.edit','applications.approve','applications.reject',
            'news.view','news.create','news.edit',
            'gallery.view','gallery.create','gallery.edit',
            'events.view',
            'dashboard.admin',
        ]);
 
        // Student — only student dashboard
        $student = Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);
        $student->syncPermissions(['dashboard.student']);
 
        $this->command->info('Roles and permissions seeded successfully.');
    }
}