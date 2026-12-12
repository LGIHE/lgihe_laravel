<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Adds gallery/video permissions additively so existing role customisations
 * are preserved (unlike re-running PermissionSeeder, which syncs).
 */
return new class extends Migration
{
    private array $permissions = [
        'view_galleries', 'create_galleries', 'update_galleries', 'delete_galleries',
        'view_videos', 'create_videos', 'update_videos', 'delete_videos',
    ];

    public function up(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        foreach ($this->permissions as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        foreach (['Super Admin', 'Admin', 'Editor'] as $roleName) {
            Role::where('name', $roleName)->where('guard_name', 'web')->first()
                ?->givePermissionTo($this->permissions);
        }

        Role::where('name', 'Viewer')->where('guard_name', 'web')->first()
            ?->givePermissionTo(['view_galleries', 'view_videos']);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }

    public function down(): void
    {
        Permission::whereIn('name', $this->permissions)->where('guard_name', 'web')->delete();
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
};
