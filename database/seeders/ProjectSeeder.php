<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            ['code' => 'RKEF', 'name' => 'Rotary Kiln Electric Furnace', 'origin_code' => 'PRSS'],
            ['code' => 'SMLT', 'name' => 'Smelter Plant Construction', 'origin_code' => 'YKSI'],
            ['code' => 'MINE', 'name' => 'Mining Operations', 'origin_code' => 'TMRI'],
            ['code' => 'JETTY', 'name' => 'Jetty Construction', 'origin_code' => 'NSTT'],
            ['code' => 'WHRB', 'name' => 'Waste Heat Recovery Boiler', 'origin_code' => 'PRSS'],
        ];

        foreach ($projects as $project) {
            $company = Company::where('origin_code', $project['origin_code'])->first();
            if ($company) {
                DB::table('projects')->updateOrInsert(
                    ['code' => $project['code']],
                    [
                        'code' => $project['code'],
                        'name' => $project['name'],
                        'company_id' => $company->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
}
