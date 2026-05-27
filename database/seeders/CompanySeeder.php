<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $companies = [
            ['origin_code' => 'YTKC', 'legal_name' => 'PT Yatika Corporindo Tama', 'status' => 'active'],
            ['origin_code' => 'NSTT', 'legal_name' => 'PT Nuansa Sakti Tama Tangerang', 'status' => 'active'],
            ['origin_code' => 'PRSS', 'legal_name' => 'PT Prasasti Smelter Sulawesi', 'status' => 'active'],
            ['origin_code' => 'TMRI', 'legal_name' => 'PT Tama Mining Resources Indonesia', 'status' => 'active'],
            ['origin_code' => 'MBID', 'legal_name' => 'PT Mega Baja Indonesia', 'status' => 'active'],
            ['origin_code' => 'YKSI', 'legal_name' => 'PT Yatika Khatulistiwa Smelter Indonesia', 'status' => 'active'],
            ['origin_code' => 'YNSI', 'legal_name' => 'PT Yatika Nusantara Smelter Indonesia', 'status' => 'active'],
        ];

        foreach ($companies as $company) {
            DB::table('companies')->updateOrInsert(
                ['origin_code' => $company['origin_code']],
                array_merge($company, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}
