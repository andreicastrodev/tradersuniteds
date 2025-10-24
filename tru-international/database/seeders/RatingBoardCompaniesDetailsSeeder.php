<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RatingBoardCompaniesDetailsSeeder extends Seeder
{
    public function run()
    {
        // Get all rows from the rating_board_companies_details table
        $companies = DB::table('rating_board_companies_details')->get();

        foreach ($companies as $company) {
            // Generate a random sequence of 1's and 0's for the 'claimed' column
            $randomClaimed = $this->generateRandomClaimed();  // Call the helper function to generate random claimed value

            // Update the 'claimed' column with the random value
            DB::table('rating_board_companies_details')
                ->where('id', $company->id)
                ->update(['claimed' => $randomClaimed]);
        }
    }

    /**
     * Generate a random string of 1's and 0's.
     *
     * @return string
     */
    private function generateRandomClaimed()
    {
        // We will generate a string of 20 characters, which will be a combination of '1' and '0'.
        // You can change 20 to whatever length you need
        $length = 20;
        $claimed = '';

        for ($i = 0; $i < $length; $i++) {
            // Randomly assign 1 or 0 for each position in the string
            $claimed .= rand(0, 1);
        }

        return $claimed;
    }
}
