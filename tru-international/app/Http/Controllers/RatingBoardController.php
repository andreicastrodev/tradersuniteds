<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

use App\Models\rating_board_user;
use App\Models\rating_board_companies;
use App\Models\rating_board_companies_details;
use App\Models\rating_board_companies_support;
use App\Models\rating_board_companies_contact;
use App\Models\rating_board_companies_countries;
use App\Models\rating_board_companies_regulatory_reputation;
use App\Models\rating_board_factor;
use App\Models\rating_board_sub_factor_comment;
use App\Models\rating_board_sub_factor_comment_file;
use App\Models\rating_board_score;
use App\Models\rating_board_score_notification;
use App\Models\rating_board_company_rankings;
use App\Models\rating_board_companies_reviews;
use App\Models\rating_board_broker;
use App\Models\User;
use App\Models\userInformation;
use App\Mail\ReviewSubmittedNotification;

class RatingBoardController extends Controller
{
    public function addCompany(Request $request)
    {
        $fullUrl = $request->company_website;
        $parsedUrl = parse_url($fullUrl);
        $originalHost = $parsedUrl['host'] ?? $parsedUrl['path'];
        $companyDirectory = preg_replace('/^www\./i', '', $originalHost);
        $hostParts = explode('.', $originalHost);
        $namingHost = count($hostParts) === 2 ? 'www.' . $originalHost : $originalHost;
        $namingParts = explode('.', $namingHost);
        $subdomain = null;
        $domainRaw = null;

        if (strtolower($namingParts[0]) === 'www' && count($namingParts) >= 3) {
            $domainRaw = $namingParts[1];
        } elseif (count($namingParts) >= 3) {
            $subdomain = strtoupper($namingParts[0]);
            $domainRaw = $namingParts[1];
        } else {
            $domainRaw = $namingParts[0];
        }

        $domainParts = explode('-', $domainRaw);
        $domainFormatted = implode('-', array_map('ucfirst', $domainParts));
        $companyName = $subdomain ? $subdomain . ' ' . $domainFormatted : $domainFormatted;

        $normalizedHost = preg_replace('/^www\./i', '', $namingHost);
        $finalUrl = 'https://' . $normalizedHost . '/';

        $duplicate = rating_board_companies::whereRaw(
            "REPLACE(company_website, 'www.', '') = REPLACE(?, 'www.', '')",
            [$finalUrl]
        )->exists();

        if ($duplicate) {
            return response()->json(['message' => 'This company is already listed.'], 409);
        }

        $company = rating_board_companies::create([
            'company_name' => $companyName,
            'company_website' => $finalUrl,
            'company_directory' => $companyDirectory,
            'created_date' => Carbon::now('UTC'),
            'updated_date' => Carbon::now('UTC')
        ]);

        rating_board_companies_details::create([
            'company_id' => $company->id,
            'name' => $companyName,
            'created_date' => Carbon::now('UTC'),
            'updated_date' => Carbon::now('UTC')
        ]);

        return response()->json([
            'message' => 'Company added successfully.',
            'data' => [
                'id' => $company->id,
                'company_name' => $companyName,
                'company_website' => $finalUrl,
                'company_directory' => $companyDirectory
            ]
        ], 201);
    }

   public function getCompany(Request $request)
{
    $perPage = (int) $request->query('per_page', 10);
    $page = (int) $request->query('page', 1);
    $sortBy = $request->query('sort_by', 'tru_rating');
    $searchQuery = $request->query('query', null);

    $companyIdsWithScores = rating_board_score::distinct()->pluck('rating_board_company_id');

    $companiesQuery = rating_board_companies::whereIn('id', $companyIdsWithScores)
        ->orderBy('created_date', 'desc');

    $companiesQuery = $this->applyFilters($companiesQuery, $request);

    $companies = $companiesQuery->get();

    $companies = $companies->map(function ($company) {
        $company = $this->attachCreatorAndAssignedUsers($company);
        $company = $this->formatCompanyDetails($company);
        $company = $this->computeCompanyScore($company);
        return $company;
    });

    if (!$searchQuery) {
        $companies = $companies->filter(function ($company) {
            return ($company->overall_score > 0 || $company->mcr_score > 0);
        })->values();
    }


    $sortField = match ($sortBy) {
        'mcr_sort' => 'mcr_score',
        'cor_sort' => 'overall_score',
        default => 'tru_rating',
    };

    $sortedCompanies = $companies->sort(function ($a, $b) use ($sortField) {
        $aVal = $a->$sortField ?? -INF;
        $bVal = $b->$sortField ?? -INF;
        return $bVal <=> $aVal;
    })->values();

    $total = $sortedCompanies->count();
    $paginatedCompanies = $sortedCompanies->slice(($page - 1) * $perPage, $perPage)->values();

    return response()->json([
        'items' => $paginatedCompanies,
        'total' => $total,
        'page' => $page,
        'per_page' => $perPage,
        'total_pages' => ceil($total / $perPage)
    ]);
}

   public function searchCompany(Request $request)
{
    $query = trim($request->query('query', ''));

    $companiesQuery = rating_board_companies::query()
        ->when($query, function ($q) use ($query) {
            $q->join('rating_board_companies_details as d', 'd.company_id', '=', 'rating_board_companies.id')
              ->where('d.name', 'like', "%{$query}%")
              ->select('rating_board_companies.*');
        })
        ->orderBy('rating_board_companies.created_date', 'desc')
        ->take(5);

    $companies = $companiesQuery->get();

    if ($companies->isEmpty()) {
        return response()->json(['items' => [], 'total' => 0]);
    }

    // Attach details, compute scores
    $companies = $companies->map(function ($company) {
        $company = $this->attachCreatorAndAssignedUsers($company);
        $company = $this->formatCompanyDetails($company);
        $company = $this->computeCompanyScore($company);
        return $company;
    });

    $sortedCompanies = $companies->sortByDesc('overall_score')->values();

    return response()->json([
        'items' => $sortedCompanies,
        'total' => $companies->count()
    ]);
}

    public function getCompanyWithRanking(Request $request)
    {
        $perPage = $request->query('per_page', 30);
        $page = $request->query('page', 1);

        $paginatedRankings = rating_board_company_rankings::orderBy('rank_position', 'asc')
            ->paginate($perPage, ['*'], 'page', $page);

        $rankings = $paginatedRankings->items();
        $companyIds = collect($rankings)->pluck('company_id');

        $companyDetails = rating_board_companies_details::whereIn('company_id', $companyIds)->get()->keyBy('company_id');
        $companyReputations = rating_board_companies_regulatory_reputation::whereIn('company_id', $companyIds)
            ->get()->groupBy('company_id');
        $companyCountries = rating_board_companies_countries::whereIn('company_id', $companyIds)
            ->get()->groupBy('company_id');

        $allFactors = rating_board_factor::where('delete_flg', 0)->get();

        $items = [];
        foreach ($rankings as $ranking) {
            $company = $ranking->company;
            $company = $this->formatCompanyDetails($company, $companyDetails, $companyReputations, $companyCountries);
            $company = $this->computeCompanyScore($company, $allFactors);
            $company->rank_position = $ranking->rank_position;
            $items[] = $company;
        }

        return response()->json([
            'items' => $items,
            'total' => $paginatedRankings->total(),
            'current_page' => $paginatedRankings->currentPage(),
            'last_page' => $paginatedRankings->lastPage(),
            'per_page' => $paginatedRankings->perPage(),
        ]);
    }

    public function getSpecificCompany($directory)
    {
        $company = rating_board_companies::where('company_directory', $directory)->first();

        if (!$company) {
            return response()->json(['error' => 'Company not found'], 404);
        }

        $company = $this->attachCreatorAndAssignedUsers($company);
        $company = $this->formatCompanyDetails($company);
        $company = $this->computeCompanyScore($company);

        return response()->json($company);
    }

    public function submitReview(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'User needs to log in before submitting a review.'], 401);
        }

        $user = Auth::user();
        $company_id = numhash($request->company_id);

        $existingReview = rating_board_companies_reviews::where('company_id', $company_id)
            ->where('user_id', $user->id)
            ->where('delete_flg', 0)
            ->first();

        if ($existingReview) {
            return response()->json([
                'alreadyReviewed' => true,
                'success' => false,
                'message' => 'You have already submitted a review for this company.'
            ], 200);
        }

        $review = rating_board_companies_reviews::create([
            'company_id' => $company_id,
            'user_id' => $user->id,
            'review_title' => $request->reviewTitle,
            'review_body' => $request->reviewText,
            'is_ongoing' => $request->isOngoing,
            'experience_start' => $request->experience_start,
            'experience_end' => $request->experience_end ?? null,
            'file_dispute' => $request->fileDispute,
            'is_flag' => 0,
            'is_anonymous' => $request->isAnonymous,
            'rating' => $request->rating,
            'created_date' => Carbon::now('UTC'),
            'created_user' => $user->id,
            'updated_date' => Carbon::now('UTC'),
            'updated_user' => $user->id,
            'delete_flg' => 0,
        ]);

        // Send email notification to broker
        try {
            $this->sendReviewNotificationToBroker($review, $company_id, $user);
        } catch (\Exception $e) {
            Log::error('Failed to send review notification email', [
                'review_id' => $review->id,
                'company_id' => $company_id,
                'error' => $e->getMessage()
            ]);
            // Continue even if email fails
        }

        return response()->json(['success' => true, 'message' => '✅ Review successfully submitted.'], 200);
    }


    // -------------------------------
    // Private Helper Methods
    // -------------------------------

    private function attachCreatorAndAssignedUsers($company)
    {
        $creator = rating_board_user::find($company->created_user);
        $company->created_user_name = $creator ? trim($creator->first_name . ' ' . $creator->last_name) : null;

        if (!empty($company->assigned_users)) {
            $assignedUserIds = explode(',', $company->assigned_users);
            $company->assigned_users = implode(',', array_map('numhash', $assignedUserIds));
        }

        return $company;
    }

    private function formatCompanyDetails($company, $detailsCollection = null, $reputationsCollection = null, $countriesCollection = null)
    {
        $details = $detailsCollection ? $detailsCollection->get($company->id) : rating_board_companies_details::where('company_id', $company->id)->first();
        $reputation = $reputationsCollection ? $reputationsCollection->get($company->id) ?? collect() : rating_board_companies_regulatory_reputation::where('company_id', $company->id)->get();
        $countries = $countriesCollection ? $countriesCollection->get($company->id) ?? collect() : rating_board_companies_countries::where('company_id', $company->id)->get();

        if ($details) {
            $company->details = [
                'name' => $details->name ?? null,
                'address' => $details->registered_address ?? null,
                'overview' => $details->overview ?? null,
                'claimed' => $details->claimed == 1,
                'image' => $details->image_url ?? null,
                'regulatory_reputation' => $reputation->map(fn($rep) => ['name' => $rep->name, 'acronym' => $rep->acronym ?? null])->values(),
                'countries' => $countries->map(fn($c) => [
                    'name' => $c->name,
                    'country_code' => $c->country_code,
                    'flag' => "https://flagcdn.com/w40/".strtolower($c->country_code).".png"
                ])->values()
            ];
        }

        return $company;
    }

    private function computeCompanyScore($company, $allFactors = null)
{
    $allFactors = $allFactors ?? rating_board_factor::where('delete_flg', 0)->get();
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
            $factorResults[$factor->id] = ['total_weighted_score' => 0, 'factor_weight' => $factorWeight];
        }

        $factorResults[$factor->id]['total_weighted_score'] += $weightedScore;
    }

    $overallScoreNumerator = 0;
    foreach ($allFactors as $factor) {
        $totalWeightedScore = $factorResults[$factor->id]['total_weighted_score'] ?? 0;
        $percentage = ($factor->rating_factor_weight > 0) ? ($totalWeightedScore / $factor->rating_factor_weight) * 100 : 0;
        $overallScoreNumerator += $percentage * $factor->rating_factor_weight;
    }

    $overallPercentage = ($totalPossibleWeight > 0) ? ($overallScoreNumerator / $totalPossibleWeight) : 0;
    $overallValueOutOf10 = round($overallPercentage / 10, 2);

    $company->overall_score = is_numeric($overallValueOutOf10) ? (float)$overallValueOutOf10 : 0.0;


    $reviews = rating_board_companies_reviews::where('company_id', $company->id)
        ->where('delete_flg', 0)
        ->where(function ($q) {
            $q->whereNull('is_flag')  
              ->orWhere('is_flag', '!=', 1);
        })
        ->get();
   
    $mcrScore = ($reviews->count() > 0) ? round(($reviews->avg('rating') / 5) * 10, 2) : 0;
    $company->mcr_score = is_numeric($mcrScore) ? (float)$mcrScore : 0.0;

    if ($company->overall_score !== null || $company->mcr_score !== null) {
        $company->tru_rating = round(($company->overall_score + $company->mcr_score) / 2, 2);
    } else {
        $company->tru_rating = null;
    }

    $company->id = numhash($company->id);

    return $company;
}


    private function applyFilters($query, $request)
    {
        $searchTerm = $request->query('query');
        $claimed = $request->query('claimed');
        $regulatoryBody = $request->query('regulatory_body');
        $country = $request->query('country');

        if (!empty($searchTerm)) {
            $companyIdsMatchingSearch = rating_board_companies_details::where('name', 'like', "%{$searchTerm}%")->pluck('company_id');
            $query->whereIn('id', $companyIdsMatchingSearch);
        }

        if (!is_null($claimed)) {
            $claimedValue = filter_var($claimed, FILTER_VALIDATE_BOOLEAN);
            $claimedCompanyIds = rating_board_companies_details::where('claimed', $claimedValue ? 1 : 0)->pluck('company_id');
            $query->whereIn('id', $claimedCompanyIds);
        }

        if (!empty($regulatoryBody)) {
            $regulatoryValues = array_map('trim', explode(',', $regulatoryBody));
            $regulatoryCompanyIds = rating_board_companies_regulatory_reputation::where(function ($q) use ($regulatoryValues) {
                foreach ($regulatoryValues as $v) {
                    $q->orWhere(fn($sq) => $sq->where('acronym', $v)->orWhere('name', 'like', "%{$v}%"));
                }
            })->distinct()->pluck('company_id');
            $query->whereIn('id', $regulatoryCompanyIds);
        }

        if (!empty($country)) {
            $countryValues = array_map('trim', explode(',', $country));
            $countryCompanyIds = rating_board_companies_countries::where(function ($q) use ($countryValues) {
                foreach ($countryValues as $v) {
                    $q->orWhere(fn($sq) => $sq->where('country_code', strtoupper($v))->orWhere('name', 'like', "%{$v}%"));
                }
            })->distinct()->pluck('company_id');
            $query->whereIn('id', $countryCompanyIds);
        }

        return $query;
    }

    /**
     * Send email notification to broker when a review is submitted
     *
     * @param rating_board_companies_reviews $review
     * @param int $company_id
     * @param User $user
     * @return void
     */
    private function sendReviewNotificationToBroker($review, $company_id, $user)
    {
        // Get the company details
        $company = rating_board_companies::find($company_id);
        if (!$company) {
            Log::warning('Company not found for review notification', ['company_id' => $company_id]);
            return;
        }

        // Get company name from details or use company_name
        $companyDetails = rating_board_companies_details::where('company_id', $company_id)->first();
        $companyName = $companyDetails->name ?? $company->company_name ?? 'Unknown Company';

        // Get broker email by matching company_id
        $broker = rating_board_broker::where('company_id', $company_id)->first();
        if (!$broker || !$broker->broker_email) {
            Log::info('No broker email found for company', [
                'company_id' => $company_id,
                'company_name' => $companyName
            ]);
            return;
        }

        // Get reviewer name
        $reviewerName = 'Anonymous User';
        if (!$review->is_anonymous) {
            $userInfo = userInformation::where('user_id', $user->id)->first();
            if ($userInfo) {
                $reviewerName = trim(($userInfo->first_name ?? '') . ' ' . ($userInfo->last_name ?? ''));
                if (empty($reviewerName)) {
                    $reviewerName = $user->email ?? 'User';
                }
            } else {
                $reviewerName = $user->email ?? 'User';
            }
        }

        // Build review URL
        $reviewUrl = url('/rating-board/companies/' . $company->company_directory . '/' . numhash($review->id));

        // Send email
        try {
            Mail::to($broker->broker_email)->send(new ReviewSubmittedNotification(
                $companyName,
                $review->review_title,
                $review->review_body,
                $review->rating,
                $reviewerName,
                $reviewUrl
            ));

            Log::info('Review notification email sent to broker', [
                'broker_email' => $broker->broker_email,
                'company_name' => $companyName,
                'review_id' => $review->id
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send review notification email', [
                'broker_email' => $broker->broker_email,
                'error' => $e->getMessage()
            ]);
            throw $e; // Re-throw to be caught by the calling method
        }
    }
}
