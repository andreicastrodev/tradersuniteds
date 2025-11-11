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
use App\Models\rating_board_sub_factor_comment;
use App\Models\rating_board_sub_factor_comment_file;
use App\Models\rating_board_score;
use App\Models\rating_board_score_notification;
use App\Models\rating_board_company_rankings;
use App\Models\rating_board_companies_reviews;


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
            return response()->json([
                'message' => 'This company is already listed.'
            ], 409);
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
    $perPage = (int) $request->query('per_page', 10); // default 10 per page
    $page = (int) $request->query('page', 1); // default page 1

    $companyIdsWithScores = rating_board_score::distinct()
        ->pluck('rating_board_company_id');
    $companiesQuery = rating_board_companies::whereIn('id', $companyIdsWithScores)
        ->orderBy('created_date', 'desc');

    // --- Filters ---
    $searchTerm = $request->query('query');
    $claimed = $request->query('claimed');
    $regulatoryBody = $request->query('regulatory_body');
    $country = $request->query('country');
    $sortBy = $request->query('sort_by', 'tru_rating'); 

    if (!empty($searchTerm)) {
        $companyIdsMatchingSearch = rating_board_companies_details::where('name', 'like', "%{$searchTerm}%")
            ->pluck('company_id');
        $companiesQuery->whereIn('id', $companyIdsMatchingSearch);
    }

    if (!is_null($claimed)) {
        $claimedValue = filter_var($claimed, FILTER_VALIDATE_BOOLEAN);
        $claimedCompanyIds = rating_board_companies_details::where('claimed', $claimedValue ? 1 : 0)
            ->pluck('company_id');
        $companiesQuery->whereIn('id', $claimedCompanyIds);
    }

    if (!empty($regulatoryBody)) {
        $regulatoryValues = array_map('trim', explode(',', $regulatoryBody));
        $regulatoryCompanyIds = rating_board_companies_regulatory_reputation::where(function ($query) use ($regulatoryValues) {
            foreach ($regulatoryValues as $value) {
                $query->orWhere(function ($subQuery) use ($value) {
                    $subQuery->where('acronym', $value)
                        ->orWhere('name', 'like', '%' . $value . '%');
                });
            }
        })
        ->distinct()
        ->pluck('company_id');

        $companiesQuery->whereIn('id', $regulatoryCompanyIds);
    }

    if (!empty($country)) {
        $countryValues = array_map('trim', explode(',', $country));
        $countryCompanyIds = rating_board_companies_countries::where(function ($query) use ($countryValues) {
            foreach ($countryValues as $value) {
                $query->orWhere(function ($subQuery) use ($value) {
                    $subQuery->where('country_code', strtoupper($value))
                        ->orWhere('name', 'like', '%' . $value . '%');
                });
            }
        })
        ->distinct()
        ->pluck('company_id');

        $companiesQuery->whereIn('id', $countryCompanyIds);
    }

    // --- Fetch all filtered companies ---
    $companies = $companiesQuery->get();

    // --- The rest of your processing (calculating scores, mcr, tru_rating) ---
    $allFactors = rating_board_factor::where('delete_flg', 0)->get();
    $totalPossibleWeight = $allFactors->sum('rating_factor_weight');
    $creatorIds = $companies->pluck('created_user')->filter()->unique();
    $creators = rating_board_user::whereIn('id', $creatorIds)->get()->keyBy('id');
    $companyDetails = rating_board_companies_details::whereIn('company_id', $companies->pluck('id'))
        ->get()
        ->keyBy('company_id');

    $companyReputations = rating_board_companies_regulatory_reputation::whereIn('company_id', $companies->pluck('id'))
        ->get()
        ->groupBy('company_id');
    $companyCountries = rating_board_companies_countries::whereIn('company_id', $companies->pluck('id'))
        ->get()
        ->groupBy('company_id');

    $finalCompanies = collect();

    foreach ($companies as $company) {
        // --- Your previous processing for each company ---
        $createdUser = $creators->get($company->created_user);
        $company->setAttribute(
            'created_user_name',
            $createdUser ? trim($createdUser->first_name . ' ' . $createdUser->last_name) : null
        );

        if (!empty($company->assigned_users)) {
            $assignedUserIds = explode(',', $company->assigned_users);
            $company->assigned_users = implode(',', array_map('numhash', $assignedUserIds));
        }
        $details = $companyDetails->get($company->id);
        $reputation = $companyReputations->get($company->id) ?? collect();
        $countries = $companyCountries->get($company->id) ?? collect();

        if ($details) {
            $company->setAttribute('details', [
                'name' => $details->name ?? null,
                'address' => $details->registered_address ?? null,
                'overview' => $details->overview ?? null,
                'claimed' => $details->claimed == 1 ? true : false,
                'image' => $details->image_url ?? null,
                'regulatory_reputation' => $reputation->map(function ($rep) {
                    return [
                        'name' => $rep->name,
                        'acronym' => $rep->acronym ?? null
                    ];
                })->values(),
                'countries' => $countries->map(function ($country) {
                    $code = strtolower($country->country_code);
                    return [
                        'name' => $country->name,
                        'country_code' => $country->country_code,
                        'flag' => "https://flagcdn.com/w40/{$code}.png"
                    ];
                })->values(),
            ]);
        }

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
                    'factor_weight' => $factorWeight
                ];
            }

            $factorResults[$factor->id]['total_weighted_score'] += $weightedScore;
        }

        $overallScoreNumerator = 0;
        foreach ($allFactors as $factor) {
            $totalWeightedScore = $factorResults[$factor->id]['total_weighted_score'] ?? 0;
            $percentage = ($factor->rating_factor_weight > 0)
                ? ($totalWeightedScore / $factor->rating_factor_weight) * 100
                : 0;
            $overallScoreNumerator += $percentage * $factor->rating_factor_weight;
        }

        $overallPercentage = ($totalPossibleWeight > 0)
            ? ($overallScoreNumerator / $totalPossibleWeight)
            : 0;

        $overallValueOutOf10 = round($overallPercentage / 10, 2);
        $company->setAttribute('overall_score', $overallValueOutOf10);
        $reviews = rating_board_companies_reviews::where('company_id', $company->id)
            ->where('delete_flg', 0)
            ->get();

        $mcrScore = ($reviews->count() > 0)
            ? round(($reviews->avg('rating') / 5) * 10, 2)
            : null;

        $company->setAttribute('mcr_score', $mcrScore);
        $truRating = null;
        if ($mcrScore !== null && $overallValueOutOf10 !== null) {
            $truRating = round(($mcrScore + $overallValueOutOf10) / 2, 2);
        }
        $company->setAttribute('tru_rating', $truRating);
        $company->id = numhash($company->id);
        $finalCompanies->push($company);
    }

    // --- Sorting ---
    switch ($sortBy) {
        case 'mcr_sort':
            $sortedCompanies = $finalCompanies->sortByDesc('mcr_score')->values();
            break;
        case 'overall_sort':
            $sortedCompanies = $finalCompanies->sortByDesc('overall_score')->values();
            break;
        default:
            $sortedCompanies = $finalCompanies->sortByDesc('tru_rating')->values();
            break;
    }

    // --- Pagination ---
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

        // 🧮 Factor setup
        $allFactors = rating_board_factor::where('delete_flg', 0)->get();
        $totalPossibleWeight = $allFactors->sum('rating_factor_weight');

        // 👥 Related data
        $creatorIds = $companies->pluck('created_user')->filter()->unique();
        $creators = rating_board_user::whereIn('id', $creatorIds)->get()->keyBy('id');

        $companyDetails = rating_board_companies_details::whereIn('company_id', $companies->pluck('id'))
            ->get()
            ->keyBy('company_id');

        $companyReputations = rating_board_companies_regulatory_reputation::whereIn('company_id', $companies->pluck('id'))
            ->get()
            ->groupBy('company_id');

        // 🧩 Process each company
        foreach ($companies as $company) {
            $createdUser = $creators->get($company->created_user);
            $company->setAttribute(
                'created_user_name',
                $createdUser ? trim($createdUser->first_name . ' ' . $createdUser->last_name) : null
            );

            if (!empty($company->assigned_users)) {
                $assignedUserIds = explode(',', $company->assigned_users);
                $company->assigned_users = implode(',', array_map('numhash', $assignedUserIds));
            }

            $details = $companyDetails->get($company->id);
            $reputation = $companyReputations->get($company->id) ?? collect();

            if ($details) {
                $website = $details->company_website ?? null;
                if ($website) {
                    $website = preg_replace('#^https?://#', '', trim($website));
                    $website = rtrim($website, '/');
                    if (!str_starts_with($website, 'www.')) {
                        $website = 'www.' . $website;
                    }
                }
                $company->setAttribute('details', [
                    'name' => $details->name ?? null,
                    'address' => $details->registered_address ?? null,
                    'overview' => $details->overview ?? null,
                    'image' => $details->image_url ?? null,
                    'website' => $website,
                    'regulatory_reputation' => $reputation->map(function ($rep) {
                        return [
                            'name' => $rep->name,
                            'acronym' => $rep->acronym ?? null
                        ];
                    })->values(),
                ]);
            }
            $scores = rating_board_score::where('rating_board_company_id', $company->id)
                ->with(['criteria.sub_factor.factor'])
                ->get();

            $factorResults = [];
            foreach ($scores as $score) {
                $criteria = $score->criteria;
                if (!$criteria || !$criteria->sub_factor || !$criteria->sub_factor->factor)
                    continue;

                $subFactor = $criteria->sub_factor;
                $factor = $subFactor->factor;

                $criteriaScore = $criteria->rating_board_criteria_score ?? 0;
                $subFactorWeight = $subFactor->rating_sub_factor_weight ?? 0;
                $factorWeight = $factor->rating_factor_weight ?? 1;

                $weightedScore = ($criteriaScore / 5) * $subFactorWeight;

                if (!isset($factorResults[$factor->id])) {
                    $factorResults[$factor->id] = [
                        'factor_id' => $factor->id,
                        'factor_name' => $factor->rating_factor_name,
                        'total_weighted_score' => 0,
                        'factor_weight' => $factorWeight
                    ];
                }

                $factorResults[$factor->id]['total_weighted_score'] += $weightedScore;
            }

            $overallScoreNumerator = 0;
            foreach ($allFactors as $factor) {
                $totalWeightedScore = $factorResults[$factor->id]['total_weighted_score'] ?? 0;
                $percentage = ($factor->rating_factor_weight > 0)
                    ? ($totalWeightedScore / $factor->rating_factor_weight) * 100
                    : 0;

                $overallScoreNumerator += $percentage * $factor->rating_factor_weight;
            }

            $overallPercentage = ($totalPossibleWeight > 0)
                ? ($overallScoreNumerator / $totalPossibleWeight)
                : 0;

            $overallValueOutOf10 = $overallPercentage / 10;
            $company->setAttribute('overall_score', round($overallValueOutOf10, 2));
            $company->id = numhash($company->id);
        }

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
    $companyDetails = rating_board_companies_details::whereIn('company_id', $companyIds)
        ->get()->keyBy('company_id');
    $companyReputations = rating_board_companies_regulatory_reputation::whereIn('company_id', $companyIds)
        ->get()->groupBy('company_id');
    $companyCountries = rating_board_companies_countries::whereIn('company_id', $companyIds)
        ->get()->groupBy('company_id');

    $allFactors = rating_board_factor::where('delete_flg', 0)->get();
    $totalPossibleWeight = $allFactors->sum('rating_factor_weight');

    $items = [];
    foreach ($rankings as $ranking) {
        $company = $ranking->company;

        $details = $companyDetails->get($company->id);
        $reputation = $companyReputations->get($company->id) ?? collect();
        $countries = $companyCountries->get($company->id) ?? collect();

        if ($details) {
            $company->setAttribute('details', [
                'name' => $details->name ?? null,
                'address' => $details->registered_address ?? null,
                'overview' => $details->overview ?? null,
                'claimed' => ($details->claimed == 1),
                'image' => $details->image_url ?? null,
                'regulatory_reputation' => $reputation->map(function ($rep) {
                    return [
                        'name' => $rep->name,
                        'acronym' => $rep->acronym ?? null,
                    ];
                })->values(),
                'countries' => $countries->map(function ($country) {
                    $code = strtolower($country->country_code);
                    return [
                        'name' => $country->name,
                        'country_code' => $country->country_code,
                        'flag' => "https://flagcdn.com/w40/{$code}.png",
                    ];
                })->values(),
            ]);
        }

        $scores = rating_board_score::where('rating_board_company_id', $company->id)
            ->with(['criteria.sub_factor.factor'])
            ->get();

        $factorResults = [];
        foreach ($scores as $score) {
            $criteria = $score->criteria;
            if (!$criteria || !$criteria->sub_factor || !$criteria->sub_factor->factor) {
                continue;
            }

            $subFactor = $criteria->sub_factor;
            $factor = $subFactor->factor;
            $criteriaScore = $criteria->rating_board_criteria_score ?? 0;
            $subFactorWeight = $subFactor->rating_sub_factor_weight ?? 0;
            $factorWeight = $factor->rating_factor_weight ?? 1;

            $weightedScore = ($criteriaScore / 5) * $subFactorWeight;

            if (!isset($factorResults[$factor->id])) {
                $factorResults[$factor->id] = [
                    'factor_id' => $factor->id,
                    'factor_name' => $factor->rating_factor_name,
                    'total_weighted_score' => 0,
                    'factor_weight' => $factorWeight,
                ];
            }
            $factorResults[$factor->id]['total_weighted_score'] += $weightedScore;
        }

        $overallScoreNumerator = 0;
        foreach ($allFactors as $factor) {
            $twScore = $factorResults[$factor->id]['total_weighted_score'] ?? 0;
            $percentage = ($factor->rating_factor_weight > 0)
                ? ($twScore / $factor->rating_factor_weight) * 100
                : 0;

            $overallScoreNumerator += ($percentage * $factor->rating_factor_weight);
        }

        $overallPercentage = ($totalPossibleWeight > 0)
            ? ($overallScoreNumerator / $totalPossibleWeight)
            : 0;
        $overallValueOutOf10 = $overallPercentage / 10;

        $company->setAttribute('overall_score', round($overallValueOutOf10, 2));
        $company->setAttribute('rank_position', $ranking->rank_position);

        // -------------------------------
        // Calculate MCR Score & TRU Rating
        // -------------------------------
        $reviews = rating_board_companies_reviews::where('company_id', $company->id)
            ->where('delete_flg', 0)
            ->get();
        $mcrScore = $reviews->count() > 0
            ? round(($reviews->avg('rating') / 5) * 10, 2)
            : null;
        $company->setAttribute('mcr_score', $mcrScore);

        $truRating = null;
        if ($mcrScore !== null && $overallValueOutOf10 !== null) {
            $truRating = round(($mcrScore + $overallValueOutOf10) / 2, 2);
        }
        $company->setAttribute('tru_rating', $truRating);

        // -------------------------------
        // Hash the company ID
        // -------------------------------
        $company->id = numhash($company->id);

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
        // Find the company by its directory name
        $company = rating_board_companies::where('company_directory', $directory)->first();

        if (!$company) {
            return response()->json(['error' => 'Company not found'], 404);
        }

        // Get all factors for weight computation
        $allFactors = rating_board_factor::where('delete_flg', 0)->get();
        $totalPossibleWeight = $allFactors->sum('rating_factor_weight');

        // Get creator
        $creator = rating_board_user::find($company->created_user);
        $company->created_user_name = $creator
            ? trim($creator->first_name . ' ' . $creator->last_name)
            : null;

        // Mask assigned user IDs
        if (!empty($company->assigned_users)) {
            $assignedUserIds = explode(',', $company->assigned_users);
            $company->assigned_users = implode(',', array_map('numhash', $assignedUserIds));
        }

        // ✅ Attach details, reputation, and countries
        $details = rating_board_companies_details::where('company_id', $company->id)->first();
        $reputation = rating_board_companies_regulatory_reputation::where('company_id', $company->id)->get();
        $countries = rating_board_companies_countries::where('company_id', $company->id)->get();

        if ($details) {
            $company->details = [
                'name'      => $details->name ?? null,
                'address'   => $details->registered_address ?? null,
                'overview'  => $details->overview ?? null,
                'image'     => $details->image_url ?? null,
                'regulatory_reputation' => $reputation->map(function ($rep) {
                    return [
                        'name'    => $rep->name,
                        'acronym' => $rep->acronym ?? null,
                    ];
                })->values(),
                'countries' => $countries->map(function ($country) {
                    $code = strtolower($country->country_code);
                    return [
                        'name' => $country->name,
                        'country_code' => $country->country_code,
                        'flag' => "https://flagcdn.com/w40/{$code}.png",
                    ];
                })->values(),
            ];
        }

        // ✅ Compute the overall rating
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
            $percentage = ($factor->rating_factor_weight > 0)
                ? ($totalWeightedScore / $factor->rating_factor_weight) * 100
                : 0;

            $overallScoreNumerator += $percentage * $factor->rating_factor_weight;
        }

        $overallPercentage = ($totalPossibleWeight > 0)
            ? ($overallScoreNumerator / $totalPossibleWeight)
            : 0;

        $overallValueOutOf10 = $overallPercentage / 10;

        $company->overall_score = round($overallValueOutOf10, 2);
        $company->id = numhash($company->id);

        return response()->json($company);
    }


    public function submitReview(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'User needs to log in before submitting a review.',
            ], 401);
        }

        $user = Auth::user();
        $company_id = numhash($request->company_id);

        // Check if user already has a review for this company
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

        $rating = $request->rating;
        $reviewText = $request->reviewText;
        $reviewTitle = $request->reviewTitle;
        $isOngoing = $request->isOngoing;
        $experience_start = $request->experience_start;
        $experience_end = $request->experience_end;
        $fileDispute = $request->fileDispute;
        $isAnonymous = $request->isAnonymous;

        $review = rating_board_companies_reviews::create([
            'company_id'       => $company_id,
            'user_id'          => $user->id,
            'review_title'     => $reviewTitle,
            'review_body'      => $reviewText,
            'is_ongoing'       => $isOngoing,
            'experience_start' => $experience_start,
            'experience_end'   => $experience_end ?? null,
            'file_dispute'     => $fileDispute,
            'is_anonymous'     => $isAnonymous,
            'rating'           => $rating,
            'created_date'     => Carbon::now('UTC'),
            'created_user'     => $user->id,
            'updated_date'     => Carbon::now('UTC'),
            'updated_user'     => $user->id,
            'delete_flg'       => 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => '✅ Review successfully submitted.'
        ], 200);
    }

}