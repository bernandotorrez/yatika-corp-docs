<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            MasterDataSeeder::class,   // Discipline codes, Document type codes, System area codes
            CompanySeeder::class,       // Companies (subsidiaries)
            ProjectSeeder::class,      // Projects (depends on companies)
            RoleSeeder::class,         // Roles with permissions
            UserSeeder::class,         // Users with role-company assignments
        ]);
    }
}
