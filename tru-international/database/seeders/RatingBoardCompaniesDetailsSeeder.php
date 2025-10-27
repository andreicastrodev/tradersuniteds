<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RatingBoardCompaniesDetailsSeeder extends Seeder
{
    public function run()
    {
        if (!app()->environment('local')) {
            $this->command->info('Skipping RatingBoardCompaniesDetailsSeeder — not in local environment.');
            return;
        }

        $companies = DB::table('rating_board_companies_details')->get();

        foreach ($companies as $company) {
            $randomClaimed = $this->generateRandomClaimed();

            DB::table('rating_board_companies_details')
                ->where('id', $company->id)
                ->update(['claimed' => $randomClaimed]);
        }

        $this->command->info('RatingBoardCompaniesDetailsSeeder ran successfully (local only).');
    }

    private function generateRandomClaimed()
    {
        $length = 20;
        $claimed = '';

        for ($i = 0; $i < $length; $i++) {
            $claimed .= rand(0, 1);
        }

        return $claimed;
    }
}
