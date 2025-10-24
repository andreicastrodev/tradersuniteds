<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class CompanyRankingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('rating_board_company_rankings')->truncate();

        $data = [];
        $now = Carbon::now();

        for ($i = 1; $i <= 120; $i++) {
            $data[] = [
                'company_id' => $i,
                'rank_position' => rand(1, 120), 
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // Insert all at once
        DB::table('rating_board_company_rankings')->insert($data);
    }
}
