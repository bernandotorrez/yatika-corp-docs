<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $allOriginCodes = ['YTKC', 'NSTT', 'PRSS', 'TMRI', 'MBID', 'YKSI', 'YNSI'];
        $allActions = ['upload', 'view', 'download', 'approve', 'delete'];

        // Build full permissions for admin (all actions on all origin codes)
        $adminPermissions = [];
        foreach ($allActions as $action) {
            $adminPermissions[$action] = $allOriginCodes;
        }
        $adminPermissions['manage_roles'] = true;
        $adminPermissions['manage_companies'] = true;
        $adminPermissions['manage_master_data'] = true;
        $adminPermissions['view_audit_logs'] = true;
        $adminPermissions['cross_subsidiary_view'] = true;

        $roles = [
            [
                'name' => 'System Administrator',
                'is_system' => true,
                'permissions' => $adminPermissions,
            ],
            [
                'name' => 'Document Controller',
                'is_system' => false,
                'permissions' => [
                    'upload' => $allOriginCodes,
                    'view' => $allOriginCodes,
                    'download' => $allOriginCodes,
                    'approve' => [],
                    'delete' => [],
                    'cross_subsidiary_view' => true,
                ],
            ],
            [
                'name' => 'Approver',
                'is_system' => false,
                'permissions' => [
                    'upload' => [],
                    'view' => $allOriginCodes,
                    'download' => $allOriginCodes,
                    'approve' => $allOriginCodes,
                    'delete' => [],
                    'cross_subsidiary_view' => true,
                ],
            ],
            [
                'name' => 'Viewer',
                'is_system' => false,
                'permissions' => [
                    'upload' => [],
                    'view' => $allOriginCodes,
                    'download' => $allOriginCodes,
                    'approve' => [],
                    'delete' => [],
                    'cross_subsidiary_view' => false,
                ],
            ],
            [
                'name' => 'Subsidiary Admin',
                'is_system' => false,
                'permissions' => [
                    'upload' => [], // scoped per user assignment
                    'view' => [],
                    'download' => [],
                    'approve' => [],
                    'delete' => [],
                    'manage_roles' => false,
                    'manage_companies' => false,
                    'cross_subsidiary_view' => false,
                ],
            ],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['name' => $role['name']],
                [
                    'name' => $role['name'],
                    'is_system' => $role['is_system'],
                    'permissions' => json_encode($role['permissions']),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
