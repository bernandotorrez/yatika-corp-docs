<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedDisciplineCodes();
        $this->seedDocumentTypeCodes();
        $this->seedSystemAreaCodes();
    }

    private function seedDisciplineCodes(): void
    {
        $codes = [
            ['code' => 'AP', 'description' => 'Apparatus Engineering'],
            ['code' => 'AU', 'description' => 'Authority Engineering'],
            ['code' => 'CD', 'description' => 'Commissioning Documentation'],
            ['code' => 'CS', 'description' => 'Civil, Structural & Architecture'],
            ['code' => 'EL', 'description' => 'Electrical System'],
            ['code' => 'EN', 'description' => 'Engineering & Design'],
            ['code' => 'GE', 'description' => 'General'],
            ['code' => 'GM', 'description' => 'Guidance, Manual Book'],
            ['code' => 'HS', 'description' => 'Health, Safety Environment'],
            ['code' => 'IC', 'description' => 'Instrumentation & Control'],
            ['code' => 'ME', 'description' => 'Mechanical Engineering'],
            ['code' => 'NC', 'description' => 'Noise Control Engineering'],
            ['code' => 'PE', 'description' => 'Process Engineering'],
            ['code' => 'PL', 'description' => 'Plant & Piping Engineering'],
            ['code' => 'PM', 'description' => 'Project Management'],
            ['code' => 'QA', 'description' => 'Quality Assurance & Control'],
            ['code' => 'TD', 'description' => 'Construction Documentation'],
            ['code' => 'VD', 'description' => 'Vendor Documentation'],
        ];

        foreach ($codes as $code) {
            DB::table('discipline_codes')->updateOrInsert(
                ['code' => $code['code']],
                array_merge($code, ['is_active' => true, 'created_at' => now(), 'updated_at' => now()])
            );
        }
    }

    private function seedDocumentTypeCodes(): void
    {
        $codes = [
            ['code' => 'BR', 'description' => 'Brochure'],
            ['code' => 'CA', 'description' => 'Calculation'],
            ['code' => 'CC', 'description' => 'Concept'],
            ['code' => 'CE', 'description' => 'Certificate'],
            ['code' => 'CH', 'description' => 'Chart'],
            ['code' => 'CL', 'description' => 'Check List'],
            ['code' => 'CM', 'description' => 'Comparison'],
            ['code' => 'CT', 'description' => 'Contract'],
            ['code' => 'DE', 'description' => 'Description'],
            ['code' => 'DG', 'description' => 'Diagram'],
            ['code' => 'DR', 'description' => 'Drawing'],
            ['code' => 'DS', 'description' => 'Data Sheet'],
            ['code' => 'EV', 'description' => 'Evaluation'],
            ['code' => 'FO', 'description' => 'Form Sheet'],
            ['code' => 'IN', 'description' => 'Invoice'],
            ['code' => 'LP', 'description' => 'Licences and Permits'],
            ['code' => 'LS', 'description' => 'List'],
            ['code' => 'MA', 'description' => 'Manual'],
            ['code' => 'MM', 'description' => 'Minutes of Meeting'],
            ['code' => 'OS', 'description' => 'Order Sheet'],
            ['code' => 'PC', 'description' => 'Pictures'],
            ['code' => 'PL', 'description' => 'Plan'],
            ['code' => 'PR', 'description' => 'Procedure'],
            ['code' => 'PT', 'description' => 'Prospect'],
            ['code' => 'RE', 'description' => 'Request'],
            ['code' => 'RP', 'description' => 'Report'],
            ['code' => 'RQ', 'description' => 'Requisition'],
            ['code' => 'SL', 'description' => 'Status Log'],
            ['code' => 'SP', 'description' => 'Specification'],
            ['code' => 'ST', 'description' => 'Study'],
            ['code' => 'TS', 'description' => 'Time Schedule'],
        ];

        foreach ($codes as $code) {
            DB::table('document_type_codes')->updateOrInsert(
                ['code' => $code['code']],
                array_merge($code, ['is_active' => true, 'created_at' => now(), 'updated_at' => now()])
            );
        }
    }

    private function seedSystemAreaCodes(): void
    {
        $codes = [
            // Main Plant
            ['code' => '1000', 'description' => 'Raw Material Receiving and Handling Area', 'category' => 'Main Plant'],
            ['code' => '1100', 'description' => 'Ore Receiving and Handling Area', 'category' => 'Main Plant'],
            ['code' => '1200', 'description' => 'Coal Receiving and Handling Area', 'category' => 'Main Plant'],
            ['code' => '1300', 'description' => 'Sub Material Receiving and Handling Area', 'category' => 'Main Plant'],
            ['code' => '2000', 'description' => 'Rotary Dryer Area', 'category' => 'Main Plant'],
            ['code' => '2100', 'description' => 'Rotary Dryer', 'category' => 'Main Plant'],
            ['code' => '2200', 'description' => 'Sizing Area', 'category' => 'Main Plant'],
            ['code' => '2300', 'description' => 'Dust Treatment Area', 'category' => 'Main Plant'],
            ['code' => '2400', 'description' => 'Conditioned Ore Storage and Handling Area', 'category' => 'Main Plant'],
            ['code' => '3000', 'description' => 'Rotary Kiln Area', 'category' => 'Main Plant'],
            ['code' => '3100', 'description' => 'Mixing and Pelletizing Plant', 'category' => 'Main Plant'],
            ['code' => '3200', 'description' => 'Rotary Kiln', 'category' => 'Main Plant'],
            ['code' => '3300', 'description' => 'Multicyclone', 'category' => 'Main Plant'],
            ['code' => '3400', 'description' => 'Flue Gas Transport', 'category' => 'Main Plant'],
            ['code' => '4000', 'description' => 'Electric Furnace Area', 'category' => 'Main Plant'],
            ['code' => '4100', 'description' => 'Calcine Transport', 'category' => 'Main Plant'],
            ['code' => '4200', 'description' => 'Top Bin System', 'category' => 'Main Plant'],
            ['code' => '4300', 'description' => 'Electrode', 'category' => 'Main Plant'],
            ['code' => '4400', 'description' => 'Electric Furnace', 'category' => 'Main Plant'],
            ['code' => '4500', 'description' => 'Cooling System', 'category' => 'Main Plant'],
            ['code' => '4600', 'description' => 'Metal Tapping System', 'category' => 'Main Plant'],
            ['code' => '5000', 'description' => 'Casting Area', 'category' => 'Main Plant'],
            ['code' => '5100', 'description' => 'Tilting Machine', 'category' => 'Main Plant'],
            ['code' => '5200', 'description' => 'Casting Machine', 'category' => 'Main Plant'],
            ['code' => '5300', 'description' => 'Packing Produk', 'category' => 'Main Plant'],
            ['code' => '6000', 'description' => 'Slag Granulation System', 'category' => 'Main Plant'],
            ['code' => '6100', 'description' => 'Slag Tapping System', 'category' => 'Main Plant'],
            ['code' => '6200', 'description' => 'Slag Granulation Pond', 'category' => 'Main Plant'],
            ['code' => '6300', 'description' => 'Slag Transportation System', 'category' => 'Main Plant'],
            // Auxiliaries
            ['code' => '8100', 'description' => 'Coal Mill Plant', 'category' => 'Auxiliaries'],
            ['code' => '8200', 'description' => 'Substation, Cubicle and SVAR Compensator', 'category' => 'Auxiliaries'],
            ['code' => '8300', 'description' => 'Emergency Power System / Compressed Air Station', 'category' => 'Auxiliaries'],
            ['code' => '8400', 'description' => 'Laboratory', 'category' => 'Auxiliaries'],
            ['code' => '8500', 'description' => 'Electrical & Instrument Workshop', 'category' => 'Auxiliaries'],
            ['code' => '8600', 'description' => 'Mechanical Workshop', 'category' => 'Auxiliaries'],
            ['code' => '8700', 'description' => 'Warehouse', 'category' => 'Auxiliaries'],
            ['code' => '8800', 'description' => 'Jetty', 'category' => 'Auxiliaries'],
            ['code' => '8900', 'description' => 'Oxygen and Nitrogen Plant', 'category' => 'Auxiliaries'],
            ['code' => '9100', 'description' => 'Water Intake System', 'category' => 'Auxiliaries'],
            ['code' => '9200', 'description' => 'Fresh Water Main Pipe System', 'category' => 'Auxiliaries'],
            ['code' => '9300', 'description' => 'Fresh Water Storage', 'category' => 'Auxiliaries'],
            ['code' => '9400', 'description' => 'Demineralized Water Treatment Plant', 'category' => 'Auxiliaries'],
            ['code' => '9500', 'description' => 'Main Office', 'category' => 'Auxiliaries'],
            ['code' => '9600', 'description' => 'Fire Fighting System', 'category' => 'Auxiliaries'],
            // General
            ['code' => '0000', 'description' => 'General', 'category' => 'General'],
        ];

        foreach ($codes as $code) {
            DB::table('system_area_codes')->updateOrInsert(
                ['code' => $code['code']],
                array_merge($code, ['is_active' => true, 'created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}
