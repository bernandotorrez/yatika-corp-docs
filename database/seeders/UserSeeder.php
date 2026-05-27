<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin Yatika',
                'email' => 'admin@yatika.co.id',
                'password' => 'password',
                'role' => 'System Administrator',
                'origin_code' => 'YTKC',
            ],
            [
                'name' => 'Document Controller PRSS',
                'email' => 'doccontrol@prss.co.id',
                'password' => 'password',
                'role' => 'Document Controller',
                'origin_code' => 'PRSS',
            ],
            [
                'name' => 'Approver NSTT',
                'email' => 'approver@nstt.co.id',
                'password' => 'password',
                'role' => 'Approver',
                'origin_code' => 'NSTT',
            ],
            [
                'name' => 'Viewer TMRI',
                'email' => 'viewer@tmri.co.id',
                'password' => 'password',
                'role' => 'Viewer',
                'origin_code' => 'TMRI',
            ],
            [
                'name' => 'Admin PRSS',
                'email' => 'admin@prss.co.id',
                'password' => 'password',
                'role' => 'Subsidiary Admin',
                'origin_code' => 'PRSS',
            ],
            [
                'name' => 'Document Controller NSTT',
                'email' => 'doccontrol@nstt.co.id',
                'password' => 'password',
                'role' => 'Document Controller',
                'origin_code' => 'NSTT',
            ],
            [
                'name' => 'Approver PRSS',
                'email' => 'approver@prss.co.id',
                'password' => 'password',
                'role' => 'Approver',
                'origin_code' => 'PRSS',
            ],
            [
                'name' => 'Document Controller YTKC',
                'email' => 'doccontrol@yatika.co.id',
                'password' => 'password',
                'role' => 'Document Controller',
                'origin_code' => 'YTKC',
            ],
        ];

        foreach ($users as $userData) {
            $user = User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make($userData['password']),
                ]
            );

            $role = Role::where('name', $userData['role'])->first();
            $company = Company::where('origin_code', $userData['origin_code'])->first();

            if ($role && $company) {
                // Sync role-company assignment (avoid duplicates)
                $user->roles()->syncWithoutDetaching([
                    $role->id => ['company_id' => $company->id],
                ]);
            }
        }
    }
}
