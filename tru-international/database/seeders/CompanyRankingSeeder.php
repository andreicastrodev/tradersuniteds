<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class CompanyRankingSeeder extends Seeder
{
    public function run(): void
    {
  
        if (!app()->environment('local')) {
            $this->command->info('⏭ Skipping CompanyRankingSeeder — not in local environment.');
            return; 
        }

        DB::table('rating_board_company_rankings')->truncate();

        $data = [];
        $now = Carbon::now();

        for ($i = 1; $i <= 10; $i++) {
            $data[] = [
                'company_id' => $i,
                'rank_position' => rand(1, 10),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('rating_board_company_rankings')->insert($data);

        $this->command->info('✅ CompanyRankingSeeder ran successfully (local only).');
    }
}
