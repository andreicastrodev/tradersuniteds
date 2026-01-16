<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

use App\Models\rating_board_user;
use App\Models\rating_board_companies;
use App\Models\rating_board_companies_details;
use App\Models\rating_board_companies_support;
use App\Models\rating_board_companies_contact;
use App\Models\rating_board_companies_countries;
use App\Models\rating_board_companies_regulatory_reputation;
use App\Models\rating_board_factor;
use App\Models\rating_board_sub_factor;
use App\Models\rating_board_sub_factor_comment;
use App\Models\rating_board_sub_factor_comment_file;
use App\Models\rating_board_score;
use App\Models\rating_board_score_notification;
use App\Models\rating_board_company_rankings;
use App\Models\rating_board_companies_reviews;
use App\Helpers\CorCalculationHelper;
use App\Models\rating_board_companies_details_broker;
use App\Models\rating_board_companies_broker;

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
    $searchQuery = $request->query('query');

    $companiesQuery = rating_board_companies::orderBy('created_date', 'desc');
    $companiesQuery = $this->applyFilters($companiesQuery, $request);
    $companies = $companiesQuery->get()->map(function ($company) {
        $this->attachCreatorAndAssignedUsers($company);
        $this->formatCompanyDetails($company);
        $this->computeCompanyScore($company);

        return $company;
    });

    if (!$searchQuery) {
        $companies = $companies->filter(fn ($company) =>
            $company->overall_score >= 0 || $company->mcr_score >= 0
        )->values();
    }

    $sortField = match ($sortBy) {
        'mcr_sort' => 'mcr_score',
        'cor_sort' => 'overall_score',
        default => 'tru_rating',
    };

    $companies = $companies->sortByDesc($sortField)->values();
    $total = $companies->count();
    $items = $companies
        ->slice(($page - 1) * $perPage, $perPage)
        ->values()
        ->map(fn ($company) => [
            'id' => $company->id,
            'company_name' => $company->company_name,
            'company_directory' => $company->company_directory,
            'company_website' => $company->company_website,
            'overall_score' => $company->overall_score,
            'mcr_score' => $company->mcr_score,
            'review_count' => $company->review_count,
            'mcr_is_weighted' => $company->mcr_is_weighted,
            'details' => [
                'name' => $company->details['name'] ?? $company->company_name,
                'claimed' => $company->details['claimed'] ?? false,
                'image' => $company->details['image'] ?? null,
                'overview' => $company->details['overview'] ?? null, 
            ],
        ]);

    return response()->json([
        'items' => $items,
        'total' => $total,
        'page' => $page,
        'per_page' => $perPage,
        'total_pages' => ceil($total / $perPage),
    ]);
}



 public function searchCompany(Request $request)
{
    $query = trim($request->query('query', ''));

    $companiesQuery = rating_board_companies::query()
        ->when($query, function ($q) use ($query) {
            $q->leftJoin('rating_board_companies_details as cd', 'cd.company_id', '=', 'rating_board_companies.id')
              ->leftJoin('rating_board_companies_broker as cb', 'cb.company_id', '=', 'rating_board_companies.id')
              ->leftJoin('rating_board_companies_details_broker as cbd', 'cbd.company_broker_id', '=', 'cb.id')
              ->where(function ($w) use ($query) {
                  $w->where('rating_board_companies.company_name', 'like', "%{$query}%")
                    ->orWhere('cd.name', 'like', "%{$query}%")
                    ->orWhere('cb.company_name', 'like', "%{$query}%")
                    ->orWhere('cbd.name', 'like', "%{$query}%");
              })
              ->select('rating_board_companies.*')
              ->distinct();
        })
        ->orderBy('rating_board_companies.created_date', 'desc')
        ->take(5);

    $companies = $companiesQuery->get();

    if ($companies->isEmpty()) {
        return response()->json(['items' => [], 'total' => 0]);
    }

    $companies = $companies->map(function ($company) {
        $this->attachCreatorAndAssignedUsers($company);
        $this->formatCompanyDetails($company);
        $this->computeCompanyScore($company);
        return $company;
    });

    return response()->json([
        'items' => $companies->sortByDesc('overall_score')->values(),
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

        rating_board_companies_reviews::create([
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

private function formatCompanyDetails(
    $company,
    $detailsCollection = null,
    $reputationsCollection = null,
    $countriesCollection = null,
    $brokerCollection = null,
    $brokerDetailsCollection = null
) {

    $details = $detailsCollection
        ? $detailsCollection->get($company->id)
        : rating_board_companies_details::where('company_id', $company->id)->first();

    $publishStatus = $details ? (int) $details->publish_status : 0;
    $broker = $brokerCollection
        ? $brokerCollection->get($company->id)
        : rating_board_companies_broker::where('company_id', $company->id)->first();
    $brokerDetails = null;
    if ($broker) {
        $brokerDetails = $brokerDetailsCollection
            ? $brokerDetailsCollection->get($broker->id)
            : rating_board_companies_details_broker::where('company_broker_id', $broker->id)->first();
    }
    $reputation = $reputationsCollection
        ? $reputationsCollection->get($company->id) ?? collect()
        : rating_board_companies_regulatory_reputation::where('company_id', $company->id)->get();

    $countries = $countriesCollection
        ? $countriesCollection->get($company->id) ?? collect()
        : rating_board_companies_countries::where('company_id', $company->id)->get();

    $finalName =
        !empty($brokerDetails?->name)
            ? $brokerDetails->name
            : (
                $publishStatus === 0 || empty($details?->name)
                    ? $company->company_name
                    : $details->name
            );
$finalOverview =
    $brokerDetails && trim((string) $brokerDetails->overview) !== ''
        ? $brokerDetails->overview
        : ($details->overview ?? null);


    $finalImage =
        !empty($brokerDetails?->image_url)
            ? $brokerDetails->image_url
            : ($details->image_url ?? null);
    $company->details = [
        'name' => $finalName,
        'address' => $details->registered_address ?? null,
        'overview' => $finalOverview,
        'claimed' => ($brokerDetails?->claimed ?? $details?->claimed) == 1,
        'image' => $finalImage,
        'ispublished' => $publishStatus,
        'regulatory_reputation' => $reputation->map(fn ($rep) => [
            'name' => $rep->name,
            'acronym' => $rep->acronym ?? null
        ])->values(),
        'countries' => $countries->map(fn ($c) => [
            'name' => $c->name,
            'country_code' => $c->country_code,
            'flag' => 'https://flagcdn.com/w40/' . strtolower($c->country_code) . '.png'
        ])->values(),
    ];

    return $company;
}

  private function computeCompanyScore($company, $allFactors = null)
{

    $allFactors = $allFactors
        ?? rating_board_factor::where('delete_flg', 0)->get();

    $allSubFactors = rating_board_sub_factor::where('delete_flg', 0)->get();

    $details = rating_board_companies_details::where(
        'company_id',
        $company->id
    )->first();

    $scores = rating_board_score::where(
            'rating_board_company_id',
            $company->id
        )
        ->where('delete_flg', 0)
        ->get();

    $corResult = CorCalculationHelper::calculateCOR(
        $scores,
        $allFactors,
        $allSubFactors
    );

    $publishStatus = $details ? (int) $details->publish_status : 1;
    $company->overall_score = ($publishStatus === 0)
        ? 0.0
        : (float) ($corResult['cor'] ?? 0.0);

    $reviews = rating_board_companies_reviews::where(
            'company_id',
            $company->id
        )
        ->where('delete_flg', 0)
        ->where(function ($q) {
            $q->whereNull('is_flag')
              ->orWhere('is_flag', '!=', 1);
        })
        ->get();

    $mcrResult = \App\Helpers\McrCalculationHelper::calculateMCR($reviews);

    $company->mcr_score     = $mcrResult['mcr_score'];
    $company->mcr_raw_value = $mcrResult['mcr_raw_value'];
    $company->review_count  = $mcrResult['review_count'] ?? $reviews->count();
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
}
