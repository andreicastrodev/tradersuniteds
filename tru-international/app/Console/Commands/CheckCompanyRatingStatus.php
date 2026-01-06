<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\rating_board_companies;
use App\Models\rating_board_companies_details;
use App\Models\rating_board_factor;
use App\Models\rating_board_score;

class CheckCompanyRatingStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'company:check-rating {companyDirectory}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check company details and Comprehensive Organization Rating publication status';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $companyDirectory = $this->argument('companyDirectory');
        
        $this->info("Checking company: {$companyDirectory}");
        $this->newLine();
        
        // Find company
        $company = rating_board_companies::where('company_directory', $companyDirectory)->first();
        
        if (!$company) {
            $this->error("Company not found with directory: {$companyDirectory}");
            return 1;
        }
        
        $this->info("✓ Company found: {$company->company_name}");
        $this->info("  ID: {$company->id}");
        $this->info("  Website: {$company->company_website}");
        $this->newLine();
        
        // Get company details
        $details = rating_board_companies_details::where('company_id', $company->id)->first();
        
        if (!$details) {
            $this->error("Company details not found!");
            return 1;
        }
        
        // Check publish status
        $publishStatus = (int) $details->publish_status;
        $publishStatusText = $publishStatus === 1 ? 'PUBLISHED' : 'NOT PUBLISHED';
        $publishStatusColor = $publishStatus === 1 ? 'green' : 'red';
        
        $this->info("📊 Publication Status:");
        $this->line("  Status: <fg={$publishStatusColor}>{$publishStatusText}</> (value: {$publishStatus})");
        $this->line("  Rich Text Content: " . (!empty($details->rich_text) ? 'Yes (has content)' : 'No (empty or null)'));
        $this->newLine();
        
        // Calculate COR score (same logic as controller)
        $allFactors = rating_board_factor::where('delete_flg', 0)->get();
        $totalPossibleWeight = $allFactors->sum('rating_factor_weight');
        
        $scores = rating_board_score::where('rating_board_company_id', $company->id)
            ->with(['criteria.sub_factor.factor'])
            ->get();
        
        $factorResults = [];
        
        foreach ($scores as $score) {
            $criteria = $score->criteria;
            if (!$criteria || !$criteria->sub_factor || !$criteria->sub_factor->factor) continue;
            
            $subFactor = $criteria->sub_factor;
            $factor = $subFactor->factor;
            
            $criteriaScore = $criteria->rating_board_criteria_score ?? 0;
            $subFactorWeight = $subFactor->rating_sub_factor_weight ?? 0;
            $factorWeight = $factor->rating_factor_weight ?? 1;
            
            $weightedScore = ($criteriaScore / 5) * $subFactorWeight;
            
            if (!isset($factorResults[$factor->id])) {
                $factorResults[$factor->id] = [
                    'total_weighted_score' => 0,
                    'factor_weight' => $factorWeight,
                ];
            }
            
            $factorResults[$factor->id]['total_weighted_score'] += $weightedScore;
        }
        
        $overallScoreNumerator = 0;
        
        foreach ($allFactors as $factor) {
            $totalWeightedScore = $factorResults[$factor->id]['total_weighted_score'] ?? 0;
            $factorWeight = $factor->rating_factor_weight;
            
            $factorScoreOutOf10 = ($factorWeight > 0)
                ? ($totalWeightedScore / $factorWeight) * 10
                : 0;
            
            $overallScoreNumerator += $factorScoreOutOf10 * $factorWeight;
        }
        
        $corScore = ($totalPossibleWeight > 0)
            ? round(($overallScoreNumerator / $totalPossibleWeight), 2)
            : 0;
        
        $this->info("📈 Comprehensive Organization Rating (COR):");
        $this->line("  COR Score: {$corScore}");
        $this->newLine();
        
        // Determine if COR section would be displayed
        $corDisplayed = !empty($corScore) && $corScore > 0 && !empty($details->rich_text);
        $displayStatus = $corDisplayed ? 'WILL BE DISPLAYED' : 'WILL NOT BE DISPLAYED';
        $displayColor = $corDisplayed ? 'green' : 'yellow';
        
        $this->info("🎯 Comprehensive Organization Rating Section:");
        $this->line("  <fg={$displayColor}>{$displayStatus}</>");
        $this->newLine();
        
        // Reasons if not displayed
        if (!$corDisplayed) {
            $this->warn("Reasons:");
            if (empty($corScore) || $corScore <= 0) {
                $this->line("  ✗ COR score is 0 or empty");
            }
            if (empty($details->rich_text)) {
                $this->line("  ✗ Rich text content is empty");
            }
            if ($publishStatus !== 1) {
                $this->line("  ✗ Publish status is not 1 (published)");
            }
        } else {
            $this->info("✓ All conditions met for displaying COR section:");
            $this->line("  ✓ COR score > 0 ({$corScore})");
            $this->line("  ✓ Rich text has content");
            $this->line("  ✓ Publish status is 1 (published)");
        }
        
        $this->newLine();
        $this->info("Summary:");
        $this->table(
            ['Field', 'Value'],
            [
                ['Company Name', $company->company_name],
                ['Company Directory', $companyDirectory],
                ['Publish Status', $publishStatusText . " ({$publishStatus})"],
                ['Rich Text Available', !empty($details->rich_text) ? 'Yes' : 'No'],
                ['COR Score', $corScore],
                ['COR Section Displayed', $corDisplayed ? 'Yes' : 'No'],
            ]
        );
        
        return 0;
    }
}
