<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RatingBoardCompaniesDetailsSeeder extends Seeder
{
    public function run()
    {
        // Only run in local environment
        if (!app()->environment('local')) {
            $this->command->info('Skipping RatingBoardCompaniesDetailsSeeder — not in local environment.');
            return;
        }

        // Kumuha lahat ng companies
        $companies = DB::table('rating_board_companies_details')->get();

        // I-loop at i-update bawat row ng random 0 o 1
        foreach ($companies as $company) {
            DB::table('rating_board_companies_details')
                ->where('id', $company->id)
                ->update(['claimed' => rand(0, 1)]);
        }

        $this->command->info('RatingBoardCompaniesDetailsSeeder ran successfully (local only).');
    }
}
