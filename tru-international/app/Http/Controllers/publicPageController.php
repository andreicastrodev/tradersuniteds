<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;

use App\Models\userInformation;
use App\Models\EducationTopic;
use App\Models\EducationLevel;
use App\Models\EducationModule;
use App\Models\EducationLesson;
use App\Models\documents;
use App\Models\User;
use App\Models\PageContent;
use App\Models\EducationCourse;
use App\Models\EducationQuiz;
use App\Models\EducationQuizAttempt;

use App\Models\rating_board_user;
use App\Models\communitrade_members;
use App\Models\rating_board_companies;
use App\Models\rating_board_companies_details;
use App\Models\rating_board_companies_support;
use App\Models\rating_board_companies_contact;
use App\Models\rating_board_companies_countries;
use App\Models\rating_board_companies_reviews;
use App\Models\rating_board_companies_reviews_likes;
use App\Models\rating_board_companies_reviews_shares;
use App\Models\rating_board_companies_reviews_history;
use App\Models\rating_board_companies_reviews_replies;
use App\Models\rating_board_companies_reviews_replies_history;
use App\Models\rating_board_companies_regulatory_reputation;
use App\Models\rating_board_factor;
use App\Helpers\CorCalculationHelper;
use App\Models\rating_board_sub_factor;
use App\Models\rating_board_sub_factor_comment;
use App\Models\rating_board_sub_factor_comment_file;
use App\Models\rating_board_score;
use App\Models\rating_board_score_notification;
use App\Models\RatingBoardClaimRequest;
use App\Models\rating_board_company_details_seo;
use Illuminate\Support\Facades\Mail;
use App\Mail\ClaimRequestConfirmation;



class publicPageController extends Controller
{
    public function homepage()
    {
        return $this->HomepageContent(
            'pages/homepage', 
            'TradersUnited: Together We are Better Traders', 
            "TradersUnited connects traders worldwide to a verified, collaborative online community. Join today to enhance your trading with community tools and resources.",
        );
    }
    public function disputeResolution()
    {
        return $this->getView('pages/dispute_resolution', 'Dispute Resolution Service - TradersUnited', "TRU's Dispute Resolution Service (DRS) helps members resolve any dispute they may have with brokers. Become a member today and be protected by DRS!");
    }
    public function unityGains()
    {
        return $this->getView('pages/unity_gains', 'Profit Sharing Program - TradersUnited', "UnityGains is an enhanced, member-focused profit-sharing program. Sign up to TradersUnited, stay active, and earn your share of TRU's profits.");
    }
    public function communitrade()
    {
        return $this->getView('pages/communitrade', 'CommuniTrade - Connect With Expert Traders', "CommuniTrade is a safe space to gain and share trading knowledge. Engage, discuss, and grow with the world's first independent online trading community.");
    }
    public function offers()
    {
        // Check if user is authenticated and has active paid membership
        if (Auth::check()) {
            $user = Auth::user();
            $membershipType = $user->membership_type;
            $membershipEnd = $user->membership_end;
            
            // Check if user has paid membership and it's still active
            if (in_array($membershipType, [2, 3, 4])) { // 2=standard, 3=prime, 4=pro
                // If membership_end is null or in the future, redirect to dashboard
                if (!$membershipEnd || \Carbon\Carbon::parse($membershipEnd)->isFuture()) {
                    return redirect()->route('dashboard')->with('info', 'You already have an active membership. Manage your subscription in the dashboard.');
                }
            }
        }
        
        return $this->getView('pages/offers', 'Membership Plan - TradersUnited', 'Explore TRU individual and corporate membership plans. Upgrade your membership to experience reliable, credible, and competitive resources and support!');
    }
    public function about()
    {
        return $this->getView('pages/about', 'About Us - TradersUnited', "The world's first verified community provider for traders worldwide. TRU takes a proactive approach to building a safer and more empowered trading world.");
    }
    public function documents()
    {
        return $this->getView('pages/legalDocument', 'Legal Documents - TradersUnited', "Review TradersUnited's legal documents to understand the rules governing your access to the TRU website and all TRU services.");
    }
    public function cookiePolicy()
    {
        return $this->getDocument('pages/document_content', 'Cookie Policy - TradersUnited', 'TRU uses cookies to help personalize and improve content and services and provide a safer experience. Discover what cookies we use and how we use them.', 'cookie-policy');
    }
    public function privacyPolicy()
    {
        return $this->getDocument('pages/document_content', 'Privacy Policy - TradersUnited', "Upholding your privacy is among TRU's top priorities. Read on to learn about our data collection process, including what data we collect and what we do with it.", 'privacy-policy');
    }
    public function termsOfUse()
    {
        return $this->getDocument('pages/document_content', 'Terms of Use - TradersUnited', 'To keep the website and services safe and relevant, TRU rules out terms of use to establish our duty as a service provider and your responsibility as a user.' ,'terms-of-use');
    }
    public function disclaimer()
    {
        return $this->getDocument('pages/document_content', 'Disclaimer - TradersUnited', "TRU provides information that is in good faith. The user's use of information and the consequences brought about by it are beyond our responsibility.", 'disclaimer');
    }
    public function WhyVerifyMyIdentity()
    {
        return $this->getDocument('pages/document_content', 'TradersUnited - Why Should You Verify Your Identity?', "Verify your TRU account in three easy steps! Processing time takes 24-48 business hours. Together, we protect one another from trading misinformation.", 'why-verify-my-identity');
    }
    public function giveawayMechanics()
    {
        return $this->getDocument('pages/document_content', 'TradersUnited - Full iPad Giveaway Mechanics ', "TradersUnited is giving away iPads to selected lucky members. Read the full rules here to learn how to participate and earn additional entry tickets.", 'giveaway-mechanics');
    }
    public function partnershipProgram()
    {
        return $this->getView('pages/partnership_program', 'Partnership Program - TradersUnited', "");
    }
    public function trualliance()
    {
        return $this->getView('pages/alliance', 'TRU Alliance - TradersUnited', "");
    }
    public function truallianceoffers()
    {
        return $this->getView('pages/alliance_offers', 'TRU Alliance Offers - TradersUnited', "");
    }
    public function search()
    {
        return $this->getView('pages/search', 'TradersUnited - Let us know how we can help. ', "");
    }
    public function contact()
    {
        return $this->getView('pages/contact', 'Contact Us | TradersUnited', "");
    }
    public function rating()
    {
        return $this->ratingBoard('pages/rating-board', 'Rating Board - TradersUnited', "");
    }
    public function ratingSearch()
    {
        return $this->ratingBoard('pages/rating-search', 'Rating Board - TradersUnited', "");
    }
    public function ratingCompanies()
    {
        return $this->ratingBoard('pages/rating-companies', 'Rating Board - TradersUnited', "");
    }
    public function reviewCompanies()
    {
        return $this->ratingBoard('pages/review-companies', 'Review - TradersUnited', "");
    }

    public function ratingViewCompany($companyId) {
        $company = rating_board_companies::where('company_directory', $companyId)->first();
        if (!$company) {
            abort(404, 'Company not found');
        }
        $allFactors = rating_board_factor::where('delete_flg', 0)->get();
       $allSubFactors = rating_board_sub_factor::where('delete_flg', 0)->get();

        $creator = rating_board_user::find($company->created_user);
        $company->created_user_name = $creator ? trim($creator->first_name . ' ' . $creator->last_name) : null;
        if (!empty($company->assigned_users)) {
            $assignedUserIds = explode(',', $company->assigned_users);
            $company->assigned_users = implode(',', array_map('numhash', $assignedUserIds));
        }
        $details = rating_board_companies_details::where('company_id', $company->id)->first();
            $seo = null;
        if ($details) {
            $seo = rating_board_company_details_seo::where(
                'company_details_id',
                $details->id
            )->first();
        }
        $reputation = rating_board_companies_regulatory_reputation::where('company_id', $company->id)->where('delete_flg', 0)->get();
        $countries = rating_board_companies_countries::where('company_id', $company->id)->where('delete_flg', 0)->get();
        $support = rating_board_companies_support::where('company_id', $company->id)->where('delete_flg', 0)->get();
        if ($details) {

            $publishStatus = (int) $details->publish_status;
            $company->details = [
                'name' => ($publishStatus === 0 || empty($details->name)) ? $company->company_name : $details->name,     
                'address'   => $details->registered_address ?? null,
                'overview'  => $details->overview ?? null,
                'registered_address' => $details->registered_address ?? null,
                'claimed'   => $details->claimed ?? 0,
                'image'     => $details->image_url ?? null,
                'publish_status' => $publishStatus,
                'regulatory_reputation' => $reputation->map(function ($rep) {
                    return [
                        'name'    => trim($rep->name ?? ''),
                        'acronym' => trim($rep->acronym ?? '')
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
                'support' => $support->map(fn ($s) => ['email' => $s->email])->values(),
                 'seo' => [
                'meta_title'       => $seo->meta_title       ?? null,
                'meta_description' => $seo->meta_description ?? null,
                'meta_keywords'    => $seo->meta_keywords    ?? null,
                'canonical_url'    => $seo->canonical_url    ?? null,
                'meta_robots'      => $seo->meta_robots      ?? null,
                'og_title'         => $seo->og_title         ?? null,
                'og_description'   => $seo->og_description   ?? null,
                'og_image'         => $seo->og_image         ?? null,
            ],
            ];
        }
        $scores = rating_board_score::where('rating_board_company_id', $company->id)
        ->with(['criteria.sub_factor.factor'])
        ->get();
       
        $company->factors = collect();
        foreach ($scores as $score) {
            $criteria = $score->criteria;
           if (!$criteria || !$criteria->sub_factor || !$criteria->sub_factor->factor) {
            continue;
        }
            $subFactor = $criteria->sub_factor;
            $factor = $subFactor->factor;
            
            if (!$company->factors->has($factor->id)) {
                $company->factors->put($factor->id, [
                    'name' => $factor->rating_factor_name,
                    'weight' => $factor->rating_factor_weight,
                    'sub_factors' => collect()
                ]);
            }
            $factorData = $company->factors->get($factor->id);
            if (!$factorData['sub_factors']->has($subFactor->id)) {
                $factorData['sub_factors']->put($subFactor->id, [
                    'name' => $subFactor->rating_sub_factor_name,
                    'weight' => $subFactor->rating_sub_factor_weight,
                    'criteria_scores' => collect()
                ]);
            }
            $subFactorData = $factorData['sub_factors']->get($subFactor->id);
             $subFactorData['criteria_scores']->push([
            'criteria_name' => $criteria->rating_board_criteria_name,
            'score' => $criteria->rating_board_criteria_score,
            'is_na' => \App\Helpers\CorCalculationHelper::isNA($criteria),
        ]);
            $factorData['sub_factors']->put($subFactor->id, $subFactorData);
            $company->factors->put($factor->id, $factorData);
        }
         $corResult = CorCalculationHelper::calculateCOR(
        $scores,
        $allFactors,
        $allSubFactors
    );
            $overallValueOutOf10 = $corResult['cor'];
        $currentUser = Auth::user();
        $reviews = rating_board_companies_reviews::where('company_id', $company->id)
        ->where('delete_flg', 0)
        ->whereIn('is_flag', [0, 2])
        ->with(['replies.createdBy'])
        ->get()
        ->map(function ($review) use ($currentUser) {
            $user = User::find($review->created_user);
            $userInfo =  userInformation::where('user_id', $user->id)->first();
            $rawStatus = $userInfo->verification_status ?? null;
            $verificationLabel = match (true) {
                $rawStatus === 3 => 'Fully Verified',
                in_array($rawStatus, [1, 2], true) => 'Partially Verified',
                $rawStatus === 0 || $rawStatus === null => 'Unverified',
                default => 'Partially Verified',
            };
            if ((int) $review->is_anonymous === 1) {
                $review->user = null;
            } else {
                if ($user) {
                    $communitradeMember =  communitrade_members::where('communitrade_id', $user->CommuniTrade_ID)->first();
                    $review->user = [
                        'id' => numhash($user->id),
                        'user_id' => $user->CommuniTrade_ID,
                        'first_name' => $userInfo->first_name ?? '',
                        'last_name' => $userInfo->last_name ?? '',
                        'full_name' => trim(($userInfo->first_name ?? '') . ' ' . ($userInfo->last_name ?? '')),
                        'country' => $userInfo->country ?? null,
                        'communiTrade_avatar' => $communitradeMember->avatar_url ?? null,
                    ];
                } else {
                    $review->user = null;
                }
            }
            // ✅ ALWAYS AVAILABLE
            $review->verification_status = $verificationLabel;
            $review->like_count = rating_board_companies_reviews_likes::where('review_id', $review->id)
            ->where('delete_flg', 0)
            ->count();
            $review->share_count = rating_board_companies_reviews_shares::where('review_id', $review->id)
            ->where('delete_flg', 0)
            ->count();
            $review->user_liked = $currentUser
            ? rating_board_companies_reviews_likes::where('review_id', $review->id)
                ->where('user_id', $currentUser->id)
                ->where('delete_flg', 0)
                ->exists()
            : false;
            $review->user_shared = $currentUser
            ? rating_board_companies_reviews_shares::where('review_id', $review->id)
                ->where('user_id', $currentUser->id)
                ->where('delete_flg', 0)
                ->exists()
            : false;
            $reviewHistoryCount = rating_board_companies_reviews_history::where('review_id', $review->id)->count();
            $review->has_history = $reviewHistoryCount > 0;
            $review->replies = $review->replies->map(function ($reply) {
                return [
                    'id' => $reply->id,
                    'reply_text' => $reply->reply_text,
                    'created_date' => $reply->created_date,
                    'has_history' =>
                        rating_board_companies_reviews_replies_history::where('reply_id', $reply->id)->count() > 0,
                ];
            });
            unset(
                $review->company_id,
                $review->created_user,
                $review->updated_date,
                $review->updated_user,
                $review->user_id
            );
            return $review;
        });
         $company->cor_score =
        (($company->details['publish_status'] ?? 0) == 0)
            ? 0
            : round($overallValueOutOf10, 2);
        $company->reviews =  $reviews;
        $BASELINE_COUNT = 20;
        $BASELINE_MEAN  = 7.5;
        $validReviews = $reviews->filter(fn($review) => isset($review->rating) && $review->rating <= 5);
        $V = $validReviews->count();
        if ($V === 0) {
            $company->mcr_score = 0.00;
            $company->mcr_raw_value = 0.0000;
        } else {
            $convertedScores = $validReviews->map(fn($review) => min($review->rating, 5) / 5 * 10);
            $R = $convertedScores->sum() / $V;
            $mcrRaw = (($BASELINE_COUNT * $BASELINE_MEAN) + ($V * $R)) / ($BASELINE_COUNT + $V);
            $company->mcr_raw_value = round($mcrRaw, 4);
            $company->mcr_score = round($mcrRaw, 2);
        }
        unset(
            $company->assigned_users,
            $company->created_date,
            $company->created_user,
            $company->created_user_name,
            $company->updated_user,
            $company->updated_date
        );


        $seo = $company->details['seo'] ?? [];

        $title = !empty($seo['meta_title'])
            ? $seo['meta_title']
            : "Company Rating - {$company->company_name}";

        $metaDescription = !empty($seo['meta_description'])
            ? $seo['meta_description']
            : ($company->details['overview']
                ?? "Read reviews, ratings, and detailed information about {$company->company_name}.");
                
        return $this->getCompanyDetails(
            'pages/rating-view-company',
            $title,
            $metaDescription
        )->with('company', $company);
    }
    
    /**
     * API endpoint to fetch company reviews with email_verified
     */
    public function fetchCompanyReviews($companyIdOrUrl)
    {
        // Try to find company by directory (ID) first
        $company = rating_board_companies::where('company_directory', $companyIdOrUrl)->first();
        
        // If not found, try by company_website (URL)
        if (!$company) {
            $company = rating_board_companies::where('company_website', $companyIdOrUrl)->first();
        }
        
        if (!$company) {
            return response()->json(['error' => 'Company not found'], 404);
        }
        
        $currentUser = Auth::user();
        
        // Fetch reviews first, then attach email_verified separately to avoid join conflicts
        $reviews = rating_board_companies_reviews::where('company_id', $company->id)
            ->where('delete_flg', 0)
            ->whereIn('is_flag', [0, 2])
            ->orderBy('created_date', 'desc')
            ->get()
            ->map(function ($review) use ($currentUser) {
                // Get email_verified from users table separately
                $emailVerified = 0;
                if ($review->user_id) {
                    $userForEmail = User::find($review->user_id);
                    $emailVerified = $userForEmail ? (int) $userForEmail->email_verified : 0;
                }
                
                // Load replies separately
                $review->replies = rating_board_companies_reviews_replies::where('review_id', $review->id)
                    ->where('delete_flg', 0)
                    ->orderBy('created_date', 'desc')
                    ->get()
                    ->map(function ($reply) {
                        return [
                            'id' => $reply->id,
                            'reply_text' => $reply->reply_text,
                            'created_date' => $reply->created_date,
                            'has_history' => rating_board_companies_reviews_replies_history::where('reply_id', $reply->id)->count() > 0,
                        ];
                    });
                
                $user = User::find($review->user_id);
                if (!$user) {
                    // If user not found, set defaults
                    $review->email_verified = (int) $emailVerified;
                    $review->is_anonymouse = (int) $review->is_anonymous;
                    $review->user = null;
                    $review->verification_status = 'Unverified';
                    return $review;
                }
                
                $userInfo = userInformation::where('user_id', $user->id)->first();
                $rawStatus = $userInfo->verification_status ?? null;
                $verificationLabel = match (true) {
                    $rawStatus === 3 => 'Fully Verified',
                    in_array($rawStatus, [1, 2], true) => 'Partially Verified',
                    $rawStatus === 0 || $rawStatus === null => 'Unverified',
                    default => 'Partially Verified',
                };
                
                if ((int) $review->is_anonymous === 1) {
                    $review->user = null;
                } else {
                    if ($user) {
                        $communitradeMember = communitrade_members::where('communitrade_id', $user->CommuniTrade_ID)->first();
                        $review->user = [
                            'id' => numhash($user->id),
                            'user_id' => $user->CommuniTrade_ID,
                            'first_name' => $userInfo->first_name ?? '',
                            'last_name' => $userInfo->last_name ?? '',
                            'full_name' => trim(($userInfo->first_name ?? '') . ' ' . ($userInfo->last_name ?? '')),
                            'country' => $userInfo->country ?? null,
                            'communiTrade_avatar' => $communitradeMember->avatar_url ?? null,
                        ];
                    } else {
                        $review->user = null;
                    }
                }
                
                // Add required fields
                $review->verification_status = $verificationLabel;
                $review->email_verified = (int) $emailVerified; // Use the joined email_verified value
                $review->is_anonymouse = (int) $review->is_anonymous; // Map is_anonymous to is_anonymouse for frontend
                
                $review->like_count = rating_board_companies_reviews_likes::where('review_id', $review->id)
                    ->where('delete_flg', 0)
                    ->count();
                $review->share_count = rating_board_companies_reviews_shares::where('review_id', $review->id)
                    ->where('delete_flg', 0)
                    ->count();
                $review->user_liked = $currentUser
                    ? rating_board_companies_reviews_likes::where('review_id', $review->id)
                        ->where('user_id', $currentUser->id)
                        ->where('delete_flg', 0)
                        ->exists()
                    : false;
                $review->user_shared = $currentUser
                    ? rating_board_companies_reviews_shares::where('review_id', $review->id)
                        ->where('user_id', $currentUser->id)
                        ->where('delete_flg', 0)
                        ->exists()
                    : false;
                $reviewHistoryCount = rating_board_companies_reviews_history::where('review_id', $review->id)->count();
                $review->has_history = $reviewHistoryCount > 0;
                
                // Hash the review ID for frontend
                $review->id = numhash($review->id);
                
                unset(
                    $review->company_id,
                    $review->created_user,
                    $review->updated_date,
                    $review->updated_user,
                    $review->user_id
                );
                
                return $review;
            });
        
        return response()->json([
            'success' => true,
            'reviews' => $reviews
        ]);
    }
    
    /**
     * API endpoint to fetch COR section HTML asynchronously
     */
    public function getCorSection($companyId)
    {
        $company = rating_board_companies::where('company_directory', $companyId)->first();

        if (!$company) {
            return response()->json(['error' => 'Company not found'], 404);
        }

        // ✅ Get all factors
        $allFactors = rating_board_factor::where('delete_flg', 0)->get();
        $totalPossibleWeight = $allFactors->sum('rating_factor_weight');

        // ✅ Details and related data
        $details = rating_board_companies_details::where('company_id', $company->id)->first();

        if (!$details) {
            return response()->json(['error' => 'Company details not found'], 404);
        }

        $publishStatus = (int) $details->publish_status;

        $company->details = [
            'id'        => $details->id,
            'company_id'=> $details->company_id,
            'name'      => $details->name ?? null,
            'address'   => $details->registered_address ?? null,
            'overview'  => $details->overview ?? null,
            'registered_address' => $details->registered_address ?? null,
            'claimed'   => $details->claimed ?? 0,
            'image'     => $details->image_url ?? null,
            'publish_status' => $publishStatus,
            'rich_text' => $publishStatus === 1
                ? $details->rich_text
                : null,
        ];

        // ✅ Fetch all scores with relationships
        $scores = rating_board_score::where('rating_board_company_id', $company->id)
            ->with(['criteria.sub_factor.factor'])
            ->get();

        // ✅ Initialize data structure
        $factorResults = [];
        $company->factors = collect();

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

            if (!$company->factors->has($factor->id)) {
                $company->factors->put($factor->id, [
                    'name' => $factor->rating_factor_name,
                    'weight' => $factor->rating_factor_weight,
                    'sub_factors' => collect(),
                ]);
            }

            $factorData = $company->factors->get($factor->id);
            if (!$factorData['sub_factors']->has($subFactor->id)) {
                $factorData['sub_factors']->put($subFactor->id, [
                    'name' => $subFactor->rating_sub_factor_name,
                    'weight' => $subFactor->rating_sub_factor_weight,
                    'criteria_scores' => collect(),
                ]);
            }

            $subFactorData = $factorData['sub_factors']->get($subFactor->id);
            $subFactorData['criteria_scores']->push([
                'criteria_name' => $criteria->rating_board_criteria_name,
                'score' => $criteriaScore,
            ]);

            $factorData['sub_factors']->put($subFactor->id, $subFactorData);
            $company->factors->put($factor->id, $factorData);
        }

        // ✅ Compute per-factor and overall score (on 10 scale)
        $overallScoreNumerator = 0;

        foreach ($allFactors as $factor) {
            $totalWeightedScore = $factorResults[$factor->id]['total_weighted_score'] ?? 0;
            $factorWeight = $factor->rating_factor_weight;

            $factorScoreOutOf10 = ($factorWeight > 0)
                ? ($totalWeightedScore / $factorWeight) * 10
                : 0;

            if ($company->factors->has($factor->id)) {
                $factorData = $company->factors->get($factor->id);
                $factorData['score'] = round($factorScoreOutOf10, 2);
                $company->factors->put($factor->id, $factorData);
            }

            $overallScoreNumerator += $factorScoreOutOf10 * $factorWeight;
        }

        $overallValueOutOf10 = ($totalPossibleWeight > 0)
            ? ($overallScoreNumerator / $totalPossibleWeight)
            : 0;

        $company->cor_score = round($overallValueOutOf10, 2);
        $company->id = numhash($company->id);

        // Check if COR section should be displayed
        $cor = $company->cor_score ?? 0;
        if (empty($cor) || $cor <= 0 || empty($company->details['rich_text'])) {
            return response()->json(['html' => '', 'available' => false]);
        }

        // Prepare factor names and scores for the view
        $factorNames = [
            'Legal and Compliance',
            'Security & Risk Management',
            'Product Range & Offering',
            'Company Stability, Integrity and Transparency',
            'Fees & Pricing',
            'Trading Platform & Technology',
            'Customer Experience & Support'
        ];
        $factorScores = $company->factors->pluck('score')->toArray() ?? [];

        // Parse rich_text to extract h2 sections for accordion
        $accordionSections = $this->parseH2Sections($company->details['rich_text']);

        // Render COR section partial
        $html = view('components.rating-board.cor-section', [
            'company' => $company,
            'cor' => $cor,
            'factorNames' => $factorNames,
            'factorScores' => $factorScores,
            'accordionSections' => $accordionSections
        ])->render();

        return response()->json(['html' => $html, 'available' => true]);
    }

    /**
     * Parse HTML content to extract sections based on h2 tags
     */
    private function parseH2Sections($html)
    {
        if (empty($html)) {
            return [];
        }

        // Use regex to find h2 tags and split content
        $sections = [];
        $pattern = '/<h2[^>]*>(.*?)<\/h2>/is';
        
        // Find all h2 tags
        preg_match_all($pattern, $html, $matches, PREG_OFFSET_CAPTURE);
        
        if (empty($matches[0])) {
            // No h2 tags found, return original content as single section
            return [[
                'title' => 'Content',
                'id' => 'cor-accordion-content',
                'content' => $html
            ]];
        }

        // Process each section
        $lastPosition = 0;
        foreach ($matches[0] as $index => $match) {
            $h2Tag = $match[0];
            $h2Position = $match[1];
            $h2Title = strip_tags($matches[1][$index][0]);
            $h2Title = trim($h2Title);
            
            // Get content before this h2 (if any)
            if ($h2Position > $lastPosition && $index === 0) {
                $beforeContent = substr($html, $lastPosition, $h2Position - $lastPosition);
                if (trim(strip_tags($beforeContent))) {
                    $sections[] = [
                        'title' => 'Legal and Compliance',
                        'id' => 'cor-accordion-legal-and-compliance',
                        'content' => trim($beforeContent)
                    ];
                }
            }
            
            // Determine end position (next h2 or end of string)
            $nextH2Position = isset($matches[0][$index + 1]) 
                ? $matches[0][$index + 1][1] 
                : strlen($html);
            
            // Extract content for this section
            $sectionContent = substr($html, $h2Position + strlen($h2Tag), $nextH2Position - $h2Position - strlen($h2Tag));
            $sectionContent = trim($sectionContent);
            
            // Decode HTML entities in title for display
            $h2TitleDecoded = html_entity_decode($h2Title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            
            // Create section
            $sectionId = 'cor-accordion-' . preg_replace('/[^a-z0-9]+/i', '-', strtolower($h2TitleDecoded));
            $sectionId = trim($sectionId, '-');
            
            $sections[] = [
                'title' => $h2TitleDecoded,
                'id' => $sectionId,
                'content' => $sectionContent
            ];
            
            $lastPosition = $nextH2Position;
        }

        return $sections;
    }
    public function replies()
{
    return $this->hasMany(rating_board_companies_reviews_replies::class, 'review_id', 'id')
        ->where('delete_flg', 0); // only active replies
}
   public function ratingCompanyReview($companyId)
    {
        $company = rating_board_companies::where('company_directory', $companyId)->first();

        if (!$company) {
            abort(404, 'Company not found');
        }

        $details = rating_board_companies_details::where('company_id', $company->id)->first();

        // ✅ Prepare minimal structure
         $publishStatus = (int) $details->publish_status;
        $companyData = [
            'id' => numhash($company->id),
            'company_website' => $company->company_website,
            'details' => $details ? [
                       'name' => ($publishStatus === 0 || empty($details->name)) 
                                    ? $company->company_name 
                                    : $details->name,    
                'overview' => $details->overview ?? null,
                'image'    => $details->image_url ?? null,
            ] : null,
        ];

        // ✅ Return to view
        return $this->getCompanyDetails(
            'pages/rating-board-review',
            'Company Rating - ' . ($details->name ?? 'Company'),
            $details->overview ?? ''
        )->with('company', $companyData);
    }

    public function ratingViewSingleReview($companyDirectory, $reviewId)
    {
        // Convert hashed review ID back to original
        $originalReviewId = numhash((int)$reviewId);
        
        // Find the review with replies
        $review = rating_board_companies_reviews::where('id', $originalReviewId)
            ->where('delete_flg', 0)
            ->with(['replies.createdBy'])
            ->first();

        if (!$review) {
            abort(404, 'Review not found');
        }

        // Find the company
        $company = rating_board_companies::where('company_directory', $companyDirectory)->first();

        if (!$company || $review->company_id != $company->id) {
            abort(404, 'Company or review not found');
        }

        // Get company details
        $details = rating_board_companies_details::where('company_id', $company->id)->first();

        // Get user information
        $currentUser = Auth::user();
        $user = User::find($review->created_user);
        
        if ($user) {
            $userInfo = userInformation::where('user_id', $user->id)->first();
            $communitradeMember = communitrade_members::where('communitrade_id', $user->CommuniTrade_ID)->first();

            $review->user = [
                'id' => numhash($user->id),
                'user_id' => $user->CommuniTrade_ID,
                'first_name' => $userInfo->first_name ?? '',
                'last_name' => $userInfo->last_name ?? '',
                'full_name' => trim(($userInfo->first_name ?? '') . ' ' . ($userInfo->last_name ?? '')),
                'country' => $userInfo->country ?? null,
                'verification_status' => $userInfo->verification_status ?? null,
                'communiTrade_avatar' => $communitradeMember->avatar_url ?? null,
            ];
        } else {
            $review->user = null;
        }

        // Get like and share counts (use originalReviewId for queries)
        $likeCount = rating_board_companies_reviews_likes::where('review_id', $originalReviewId)
            ->where('delete_flg', 0)
            ->count();
        
        $shareCount = rating_board_companies_reviews_shares::where('review_id', $originalReviewId)
            ->where('delete_flg', 0)
            ->count();
        
        // Check if current user liked/shared this review
        $userLiked = false;
        $userShared = false;
        if ($currentUser) {
            $userLiked = rating_board_companies_reviews_likes::where('review_id', $originalReviewId)
                ->where('user_id', $currentUser->id)
                ->where('delete_flg', 0)
                ->exists();
            
            $userShared = rating_board_companies_reviews_shares::where('review_id', $originalReviewId)
                ->where('user_id', $currentUser->id)
                ->where('delete_flg', 0)
                ->exists();
        }

        $review->like_count = $likeCount;
        $review->share_count = $shareCount;
        $review->user_liked = $userLiked;
        $review->user_shared = $userShared;
        
        // Check review history count
        $reviewHistoryCount = rating_board_companies_reviews_history::where('review_id', $originalReviewId)->count();
        $review->has_history = $reviewHistoryCount > 0;
        
        // Process replies with history count
        $review->replies = $review->replies->map(function ($reply) {
            $replyHistoryCount = rating_board_companies_reviews_replies_history::where('reply_id', $reply->id)->count();
            return [
                'id' => $reply->id,
                'reply_text' => $reply->reply_text,
                'created_date' => $reply->created_date,
                'has_history' => $replyHistoryCount > 0,
            ];
        });
        
        $review->id = numhash($review->id); // Hash the ID for the view

        // Prepare company data
        $company->id = numhash($company->id);
        $company->details = $details ? [
            'name' => $details->name ?? null,
            'overview' => $details->overview ?? null,
            'image' => $details->image_url ?? null,
        ] : null;

        // Return to view
        return $this->getCompanyDetails(
            'pages/rating-view-single-review',
            'Review - ' . ($details->name ?? $company->company_name),
            $review->review_title ?? ''
        )->with([
            'review' => $review,
            'company' => $company
        ]);
    }

    public function getReviewHistoryPublic($companyDirectory, $reviewId)
    {
        // Convert hashed review ID back to original
        $originalReviewId = numhash((int)$reviewId);
        
        // Find the review
        $review = rating_board_companies_reviews::where('id', $originalReviewId)
            ->where('delete_flg', 0)
            ->first();

        if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'Review not found'
            ], 404);
        }

        // Verify company matches
        $company = rating_board_companies::where('company_directory', $companyDirectory)->first();
        if (!$company || $review->company_id != $company->id) {
            return response()->json([
                'success' => false,
                'message' => 'Company or review not found'
            ], 404);
        }

        // Get history entries
        $history = rating_board_companies_reviews_history::where('review_id', $originalReviewId)
            ->orderBy('edited_date', 'desc')
            ->get()
            ->map(function ($entry) {
                return [
                    'id' => $entry->id,
                    'review_title' => $entry->review_title,
                    'review_body' => $entry->review_body,
                    'rating' => $entry->rating,
                    'is_ongoing' => $entry->is_ongoing,
                    'experience_start' => $entry->experience_start,
                    'experience_end' => $entry->experience_end,
                    'file_dispute' => $entry->file_dispute,
                    'is_anonymous' => $entry->is_anonymous,
                    'edited_date' => $entry->edited_date,
                    'edited_by_user_id' => $entry->edited_by_user_id,
                ];
            });

        return response()->json([
            'success' => true,
            'history' => $history
        ]);
    }

    public function getReplyHistoryPublic($companyDirectory, $reviewId, $replyId)
    {
        // Convert hashed IDs back to original
        $originalReviewId = numhash((int)$reviewId);
        $originalReplyId = numhash((int)$replyId);
        
        // Find the reply
        $reply = rating_board_companies_reviews_replies::where('id', $originalReplyId)
            ->where('review_id', $originalReviewId)
            ->where('delete_flg', 0)
            ->first();

        if (!$reply) {
            return response()->json([
                'success' => false,
                'message' => 'Reply not found'
            ], 404);
        }

        // Verify company matches
        $company = rating_board_companies::where('company_directory', $companyDirectory)->first();
        if (!$company || $reply->company_id != $company->id) {
            return response()->json([
                'success' => false,
                'message' => 'Company or reply not found'
            ], 404);
        }

        // Get history entries
        $history = rating_board_companies_reviews_replies_history::where('reply_id', $originalReplyId)
            ->orderBy('edited_date', 'desc')
            ->get()
            ->map(function ($entry) {
                return [
                    'id' => $entry->id,
                    'reply_text' => $entry->reply_text,
                    'edited_date' => $entry->edited_date,
                    'edited_by_user_id' => $entry->edited_by_user_id,
                ];
            });

        return response()->json([
            'success' => true,
            'history' => $history
        ]);
    }
    // public function termsOfServices()
    // {
    //     return $this->getView('pages/maintenance', 'TradersUnited - Terms of Services', '');
    // }

    // public function feedback()
    // {
    //     return $this->getView('pages/maintenance', 'TradersUnited - Feedback', '');
    // }


    public function helpCenter()
    {
        return $this->getView('pages/maintenance', 'TradersUnited - Help Center', '');
    }

    // public function partnershipProgram()
    // {
    //     return $this->getView('pages/maintenance', 'TradersUnited - Partnership Program');
    // }

    public function emailVerify($token)
    {
        return $this->getView('pages/email_verify', 'TradersUnited - Verified Email Address', '');
    }

    private function HomepageContent($view, $title, $meta_description)
    {
        // Fetch page contents, move logic out of the closure
        // $pageContents = $this->getPageContent();

        if (Auth::check()) {
            $user = Auth::user();
            $user_auth = User::with('userInformation')->find($user->id);

            $numhashed_id = numhash($user->id);
            $userInfo = $user_auth->userInformation;
            $user_communitrade_profile_url = $user_auth->CommuniTrade_Profile;
            $parsedUrl = parse_url($user_communitrade_profile_url, PHP_URL_PATH);
            $public_uid = basename($parsedUrl);
            $user_communitrade_id = $user_auth->CommuniTrade_ID;

            // ✅ Add your session cookies here
            $cookies = config('services.communitytrade.cookies');

            // 🔧 Fetch community info with required cookies (authenticated request)
            $responseCommunity = Http::withHeaders([
                'Cookie' => $cookies
            ])->get("https://communitrade.tradersunited.org/internal_api/profiles/$public_uid?page_name=profile_view");

            $communityInfo = $responseCommunity->successful() ? $responseCommunity->json() : null;

            // ✅ Fetch gamification info directly without caching (assuming no auth needed here)
            $responseGamification = Http::get("https://communitrade.tradersunited.org/internal_api/gamification/members?member_ids[]=$user_communitrade_id");
            $comunitradeGamification = $responseGamification->successful() ? $responseGamification->json() : null;

            return view($view, [
                'title' => $title,
                'meta_description' => $meta_description,
                'user_id' => $numhashed_id,
                'user' => $user_auth,
                'userInfo' => $userInfo,
                'last_loggin' => $user->Loggin_start,
                'communityInfo' => $communityInfo,
                'comunitradeGamification' => $comunitradeGamification,
                'public_uid' => $public_uid
            ]);

        } else {
            return view($view, [
                'title' => $title,
                'meta_description' => $meta_description
            ]);
        }
    }

    // Separate methods for caching logic

    private function getPageContent()
    {
        return Cache::remember('homepage_content', 60, function() {
            return PageContent::where('page_name', 'Home_page')->get();
        });
    }

    private function getCommunityInfo()
    {
        return Cache::remember('community_info', 60, function() {
            $response = Http::get("https://communitrade.tradersunited.org/internal_api/profiles/5ef1e536?page_name=profile_view");
            return $response->successful() ? $response->json() : null;
        });
    }

    private function getShowModal($user)
    {
        return Cache::remember('show_modal_' . $user->id, 60, function() use ($user) {
            return $this->shouldShowModal($user);
        });
    }

    private function getCircleAccount($user)
    {
        return Cache::remember('circle_account_' . $user->id, 60, function() use ($user) {
            return $this->shouldShowCircle($user);
        });
    }

    private function getView($view, $title, $meta_description)
    {


        if(Auth::check()) {
            $user = Auth::user();

            $user_auth = User::with('userInformation')->find($user->id);

            $numhashed_id = numhash($user->id);
            $userInfo = $user_auth->userInformation;
            $user_communitrade_profile_url = $user_auth->CommuniTrade_Profile;
            $parsedUrl = parse_url($user_communitrade_profile_url, PHP_URL_PATH);
            $public_uid = basename($parsedUrl);
            $user_communitrade_id = $user_auth->CommuniTrade_ID;

            // ✅ Add your session cookies here
            $cookies = config('services.communitytrade.cookies');

            // 🔧 Fetch community info with required cookies (authenticated request)
            $responseCommunity = Http::withHeaders([
                'Cookie' => $cookies
            ])->get("https://communitrade.tradersunited.org/internal_api/profiles/$public_uid?page_name=profile_view");

            $communityInfo = $responseCommunity->successful() ? $responseCommunity->json() : null;

            // Fetch gamification info directly without caching
            $responseGamification = Http::get("https://communitrade.tradersunited.org/internal_api/gamification/members?member_ids[]=$user_communitrade_id");
            $comunitradeGamification = $responseGamification->successful() ? $responseGamification->json() : null;

            return view($view, [
                'title' => $title,
                'meta_description' => $meta_description,
                'user_id' => $numhashed_id,
                'user' => $user_auth,
                'userInfo' => $userInfo,
                'last_loggin' => $user->Loggin_start,
                'communityInfo' => $communityInfo,
                'comunitradeGamification' => $comunitradeGamification
            ]);
        } else {
            return view($view, ['title' => $title, 'meta_description' => $meta_description]);
        }
    }

    private function getCompanyDetails($view, $title, $meta_description)
    {

        if(Auth::check()) {
            $user = Auth::user();

            $user_auth = User::with('userInformation')->find($user->id);

            $numhashed_id = numhash($user->id);
            $userInfo = $user_auth->userInformation;
            $user_communitrade_profile_url = $user_auth->CommuniTrade_Profile;
            $parsedUrl = parse_url($user_communitrade_profile_url, PHP_URL_PATH);
            $public_uid = basename($parsedUrl);
            $user_communitrade_id = $user_auth->CommuniTrade_ID;

            // ✅ Add your session cookies here
            $cookies = config('services.communitytrade.cookies');

            // 🔧 Fetch community info with required cookies (authenticated request)
            $responseCommunity = Http::withHeaders([
                'Cookie' => $cookies
            ])->get("https://communitrade.tradersunited.org/internal_api/profiles/$public_uid?page_name=profile_view");

            $communityInfo = $responseCommunity->successful() ? $responseCommunity->json() : null;

            // Fetch gamification info directly without caching
            $responseGamification = Http::get("https://communitrade.tradersunited.org/internal_api/gamification/members?member_ids[]=$user_communitrade_id");
            $comunitradeGamification = $responseGamification->successful() ? $responseGamification->json() : null;

            return view($view, [
                'title' => $title,
                'meta_description' => $meta_description,
                'user_id' => $numhashed_id,
                'user' => $user_auth,
                'userInfo' => $userInfo,
                'last_loggin' => $user->Loggin_start,
                'communityInfo' => $communityInfo,
                'comunitradeGamification' => $comunitradeGamification
            ]);
        } else {
            return view($view, ['title' => $title, 'meta_description' => $meta_description]);
        }
    }

    private function getDocument($view, $title, $meta_description, $slug)
    {

        $document = documents::where('document_slug', $slug)->where('delete_flg', 0)->first();
        if(Auth::check()) {
            $user = Auth::user();

            $user_auth = User::with('userInformation')->find($user->id);

            $numhashed_id = numhash($user->id);
            $userInfo = $user_auth->userInformation;
            $user_communitrade_profile_url = $user_auth->CommuniTrade_Profile;
            $parsedUrl = parse_url($user_communitrade_profile_url, PHP_URL_PATH);
            $public_uid = basename($parsedUrl);
            $user_communitrade_id = $user_auth->CommuniTrade_ID;

            // ✅ Add your session cookies here
            $cookies = config('services.communitytrade.cookies');

            // 🔧 Fetch community info with required cookies (authenticated request)
            $responseCommunity = Http::withHeaders([
                'Cookie' => $cookies
            ])->get("https://communitrade.tradersunited.org/internal_api/profiles/$public_uid?page_name=profile_view");

            $communityInfo = $responseCommunity->successful() ? $responseCommunity->json() : null;

            // Fetch gamification info directly without caching
            $responseGamification = Http::get("https://communitrade.tradersunited.org/internal_api/gamification/members?member_ids[]=$user_communitrade_id");
            $comunitradeGamification = $responseGamification->successful() ? $responseGamification->json() : null;

            return view($view, [
                'title' => $title,
                'meta_description' => $meta_description,
                'user_id' => $numhashed_id,
                'user' => $user_auth,
                'userInfo' => $userInfo,
                'last_loggin' => $user->Loggin_start,
                'communityInfo' => $communityInfo,
                'comunitradeGamification' => $comunitradeGamification,
                'document' => $document
            ]);

        } else {
            return view($view, ['title' => $title, 'meta_description' => $meta_description, 'document' => $document]);
        }
    }

    private function shouldShowModal($user)
    {
        if (!$user->Loggin_start) {
            // If the last modal shown time is not set, show the modal
            return true;
        }

        // Check if it has been more than 24 hours since the last time the modal was shown
        return Carbon::parse($user->Loggin_start)->addHours(24)->isPast();
    }

    private function shouldShowCircle($user)
    {
        try {
            $email = $user->email;

            $response = Http::withHeaders([
                'Authorization' => 'Token KMn36NzW8CcdThmcdkv5YCeLRyN2WFDX'
            ])->GET('https://app.circle.so/api/v1/community_members/search?', [
                'email' => $email,
                'community_id' => 133125
            ]);

            return $response->json();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }


    /* TradeGeek Pages */

    public function tradeGeek()
    {
        return $this->getTradeGeek('pages/education/education', 'TradersUnited - TradeGeek', "Learn for free with TradeGeek's comprehensive trading courses. Start with beginner lessons and read your way to online trading success.");
    }

    public function tradeGeekCourses($slug)
    {
        // $slug = strtolower($slug);

        return $this->getTradeGeekCourses('pages/education/educationCourse', 'TradersUnited - TradeGeek Courses', 'TradeGeek forex program equips you with essential trading knowledge, including the forex basics, effective strategies, advanced analyzing methods, and more!', $slug);
    }

    public function tradeGeekCourse($topic, $slug)
    {


        return $this->getTradeGeekCourse('pages/education/educationModule', 'TradersUnited - TradeGeek Course', $topic, $slug);
    }

    public function tradeGeekLesson($topic, $course_slug, $slug)
    
    {
        // $topic = strtolower($topic);
        // $course_slug = strtolower($course_slug);
        // $slug = strtolower($slug);

        return $this->getTradeGeekLesson('pages/education/educationLesson', 'TradersUnited - TradeGeek Lesson', $topic, $course_slug, $slug);
    }

    private function getTradeGeek($view, $title, $meta_description)
    {
        $educationTopics = EducationTopic::where('delete_flg', 0)->get();

        if(Auth::check()) {
            $user = Auth::user();

            $user_auth = User::with('userInformation')->find($user->id);

            $numhashed_id = numhash($user->id);
            $userInfo = $user_auth->userInformation;
            $user_communitrade_profile_url = $user_auth->CommuniTrade_Profile;
            $parsedUrl = parse_url($user_communitrade_profile_url, PHP_URL_PATH);
            $public_uid = basename($parsedUrl);
            $user_communitrade_id = $user_auth->CommuniTrade_ID;

            // ✅ Add your session cookies here
            $cookies = config('services.communitytrade.cookies');

            // 🔧 Fetch community info with required cookies (authenticated request)
            $responseCommunity = Http::withHeaders([
                'Cookie' => $cookies
            ])->get("https://communitrade.tradersunited.org/internal_api/profiles/$public_uid?page_name=profile_view");

            $communityInfo = $responseCommunity->successful() ? $responseCommunity->json() : null;

            // Fetch gamification info directly without caching
            $responseGamification = Http::get("https://communitrade.tradersunited.org/internal_api/gamification/members?member_ids[]=$user_communitrade_id");
            $comunitradeGamification = $responseGamification->successful() ? $responseGamification->json() : null;

            return view($view, [
                'title' => $title,
                'meta_description' => $meta_description,
                'user_id' => $numhashed_id,
                'user' => $user_auth,
                'userInfo' => $userInfo,
                'last_loggin' => $user->Loggin_start,
                'communityInfo' => $communityInfo,
                'comunitradeGamification' => $comunitradeGamification,
                'educationTopics' => $educationTopics
            ]);

        } else {
            return view($view, ['title' => $title, 'meta_description' => $meta_description, 'educationTopics' => $educationTopics]);
        }
    }

    private function getTradeGeekCourses($view, $title, $meta_description, $slug)
    {

        $educationLevels = EducationLevel::where('delete_flg', 0)
            ->orderBy('sort_id') // Add orderBy clause here
            ->get();

        foreach ($educationLevels as $level) {
            $level->id = numhash($level->id);
        }

        // Perform a case-sensitive query
        $educationTopic = EducationTopic::whereRaw('BINARY name_topic = ?', [$slug])->first();

        if ($educationTopic) {
            $topic_id = $educationTopic->id;

            // Get the education courses based on the topic ID
            $educationCourses = EducationCourse::where('education_topic_id', $topic_id)
                ->where('delete_flg', 0)
                ->orderBy('education_level_id') // Order by education_level_id first
                ->orderBy('sort_id') // Add orderBy clause here
                ->get();

            foreach ($educationCourses as $educationCourselevel) {
                $educationCourselevel->education_level_id = numhash($educationCourselevel->education_level_id);
            }

            if (Auth::check()) {
                $user = Auth::user();

                $user_auth = User::with('userInformation')->find($user->id);

                $numhashed_id = numhash($user->id);
                $userInfo = $user_auth->userInformation;
                $user_communitrade_profile_url = $user_auth->CommuniTrade_Profile;
                $parsedUrl = parse_url($user_communitrade_profile_url, PHP_URL_PATH);
                $public_uid = basename($parsedUrl);
                $user_communitrade_id = $user_auth->CommuniTrade_ID;

                // ✅ Add your session cookies here
                $cookies = config('services.communitytrade.cookies');

                // 🔧 Fetch community info with required cookies (authenticated request)
                $responseCommunity = Http::withHeaders([
                    'Cookie' => $cookies
                ])->get("https://communitrade.tradersunited.org/internal_api/profiles/$public_uid?page_name=profile_view");

                $communityInfo = $responseCommunity->successful() ? $responseCommunity->json() : null;

                // Fetch gamification info directly without caching
                $responseGamification = Http::get("https://communitrade.tradersunited.org/internal_api/gamification/members?member_ids[]=$user_communitrade_id");
                $comunitradeGamification = $responseGamification->successful() ? $responseGamification->json() : null;

                return view($view, [
                    'title' => $title,
                    'meta_description' => $meta_description,
                    'user_id' => $numhashed_id,
                    'user' => $user_auth,
                    'userInfo' => $userInfo,
                    'last_loggin' => $user->Loggin_start,
                    'communityInfo' => $communityInfo,
                    'comunitradeGamification' => $comunitradeGamification,
                    'educationLevels' => $educationLevels, 
                    'educationCourses' => $educationCourses, 
                    'slug' => $slug
                ]);

            } else {
                return view($view, ['title' => $title, 'meta_description' => $meta_description, 'educationLevels' => $educationLevels, 'educationCourses' => $educationCourses, 'slug' => $slug]);
            }
        } else {
            // Redirect to /tradegeek if the education topic is not found
            return redirect('/tradegeek');
        }
    }




    private function getTradeGeekCourse($view, $title, $topic, $slug)
    {
        // Validate the topic
        $educationTopic = EducationTopic::whereRaw('BINARY name_topic = ?', [$topic])->first();
        if (!$educationTopic) {
            return redirect('/tradegeek');
        }

        // Validate the course slug and ensure it matches the topic
        $educationCourse = EducationCourse::where('course_slug', $slug)
            ->where('delete_flg', 0)
            ->where('education_topic_id', $educationTopic->id)
            ->first();

        if (!$educationCourse) {
            $safeTopic = htmlspecialchars($topic, ENT_QUOTES, 'UTF-8');
            return redirect("/tradegeek/$safeTopic");
        }
            

        $educationLevel = EducationLevel::where('id', $educationCourse->education_level_id)->first();

        // Get the next course
        $educationNextCourse_sort_id = $educationCourse->sort_id + 1;
        $educationNextCourse = EducationCourse::where('sort_id', $educationNextCourse_sort_id)
            ->where('delete_flg', 0)
            ->where('education_level_id', $educationLevel->id)
            ->where('education_topic_id', $educationTopic->id)
            ->first();

        if ($educationNextCourse) {
            $educationNextCourse_slug = $educationNextCourse->course_slug;
        } else {
            // Fetch the next level when there's no next course
            $educationNextLevel_sort_id = $educationLevel->sort_id + 1;
            $educationNextLevel = EducationLevel::where('sort_id', $educationNextLevel_sort_id)->first();

            if ($educationNextLevel) {
                $educationNextCourseLevel = EducationCourse::where('sort_id', 1)
                    ->where('delete_flg', 0)
                    ->where('education_level_id', $educationNextLevel->id)
                    ->where('education_topic_id', $educationTopic->id)
                    ->first();

                if ($educationNextCourseLevel) {
                    $educationNextCourse_slug = $educationNextCourseLevel->course_slug;
                } else {
                    $educationNextCourse_slug = null;
                }
            } else {
                $educationNextCourse_slug = null;
            }
        }

        // Get the previous course
        $educationPrevCourse_sort_id = $educationCourse->sort_id - 1;
        $educationPrevCourse = EducationCourse::where('sort_id', $educationPrevCourse_sort_id)
            ->where('delete_flg', 0)
            ->where('education_level_id', $educationLevel->id)
            ->where('education_topic_id', $educationTopic->id)
            ->first();

        if ($educationPrevCourse) {
            $educationPrevCourse_slug = $educationPrevCourse->course_slug;
        } else {
            // Fetch the previous level when there's no previous course
            $educationPrevLevel_sort_id = $educationLevel->sort_id - 1;
            $educationPrevLevel = EducationLevel::where('sort_id', $educationPrevLevel_sort_id)->first();

            if ($educationPrevLevel) {
                $educationPrevCourseLevel = EducationCourse::where('delete_flg', 0)
                    ->where('education_level_id', $educationPrevLevel->id)
                    ->where('education_topic_id', $educationTopic->id)
                    ->orderBy('sort_id', 'desc')
                    ->first();

                if ($educationPrevCourseLevel) {
                    $educationPrevCourse_slug = $educationPrevCourseLevel->course_slug;
                } else {
                    $educationPrevCourse_slug = null;
                }
            } else {
                $educationPrevCourse_slug = null;
            }
        }

        $educationCourse_id = $educationCourse->id;

        // Get the education modules based on the course ID
        $educationModules = EducationModule::where('education_course_id', $educationCourse_id)
            ->where('delete_flg', 0)
            ->orderBy('sort_id')
            ->get();

        foreach ($educationModules as $educationModule) {
            $educationModule->Hashed_id = numhash($educationModule->id);

            // Get the lessons associated with this module
            $educationModule->lessons = EducationLesson::where('education_module_id', $educationModule->id)
                ->where('delete_flg', 0)
                ->orderBy('sort_id')
                ->get();
        }

        if (Auth::check()) {
            $user = Auth::user();

            $user_auth = User::with('userInformation')->find($user->id);

            $numhashed_id = numhash($user->id);
            $userInfo = $user_auth->userInformation;
            $user_communitrade_profile_url = $user_auth->CommuniTrade_Profile;
            $parsedUrl = parse_url($user_communitrade_profile_url, PHP_URL_PATH);
            $public_uid = basename($parsedUrl);
            $user_communitrade_id = $user_auth->CommuniTrade_ID;

            // ✅ Add your session cookies here
            $cookies = config('services.communitytrade.cookies');

            // 🔧 Fetch community info with required cookies (authenticated request)
            $responseCommunity = Http::withHeaders([
                'Cookie' => $cookies
            ])->get("https://communitrade.tradersunited.org/internal_api/profiles/$public_uid?page_name=profile_view");

            $communityInfo = $responseCommunity->successful() ? $responseCommunity->json() : null;

            // Fetch gamification info directly without caching
            $responseGamification = Http::get("https://communitrade.tradersunited.org/internal_api/gamification/members?member_ids[]=$user_communitrade_id");
            $comunitradeGamification = $responseGamification->successful() ? $responseGamification->json() : null;

            return view($view, [
                'title' => $title,
                'user_id' => $numhashed_id,
                'user' => $user_auth,
                'userInfo' => $userInfo,
                'last_loggin' => $user->Loggin_start,
                'communityInfo' => $communityInfo,
                'comunitradeGamification' => $comunitradeGamification,
                'educationCourse' => $educationCourse,
                'meta_description' => $educationCourse->meta_description,
                'educationLevel' => $educationLevel,
                'educationTopic' => $educationTopic,
                'educationModules' => $educationModules,
                'educationCourseNext' => $educationNextCourse_slug,
                'educationCoursePrev' => $educationPrevCourse_slug,
            ]);


        } else {
            return view($view, [
                'title' => "TradersUnited - $educationCourse->name_course",
                'meta_description' => $educationCourse->meta_description,
                'educationCourse' => $educationCourse,
                'educationLevel' => $educationLevel,
                'educationTopic' => $educationTopic,
                'educationModules' => $educationModules,
                'educationCourseNext' => $educationNextCourse_slug,
                'educationCoursePrev' => $educationPrevCourse_slug,
            ]);
        }
    }

    private function getTradeGeekLesson($view, $title_name, $topic, $course_slug, $slug)
    {

        $educationTopic = EducationTopic::whereRaw('BINARY name_topic = ?', [$topic])->first();
        if (!$educationTopic) {
            // abort(404, 'Education topic not found.');
            return redirect('/tradegeek');
        }
        $educationCourse = EducationCourse::whereRaw('BINARY course_slug = ?', $course_slug)->where('delete_flg', 0)->first();
        if (!$educationCourse) {
            // abort(404, 'Education topic not found.');
            $safeTopic = htmlspecialchars($topic, ENT_QUOTES, 'UTF-8');
            return redirect("/tradegeek/$safeTopic");
        }
        $educationLevel = EducationLevel::where('id', $educationCourse->education_level_id)->first();
        $educationLesson = EducationLesson::whereRaw('BINARY slug_lesson = ?', $slug)->first();
        if (!$educationLesson) {
            // abort(404, 'Education topic not found.');
            $safeTopic = htmlspecialchars($topic, ENT_QUOTES, 'UTF-8');
            $safeCourse_slug = htmlspecialchars($course_slug, ENT_QUOTES, 'UTF-8');
            return redirect("/tradegeek/$safeTopic/$safeCourse_slug");
        }
        $educationModule =  EducationModule::where('id', $educationLesson->education_module_id)->first();

        // Validate the topic
        

        $lesson_title = $educationLesson->name_lesson;

        // For Previous Lesson
        $Previous_educationLesson = EducationLesson::where('sort_id', $educationLesson->sort_id - 1)
            ->where('education_module_id', $educationModule->id)
            ->where('delete_flg', 0)
            ->first();

        if ($Previous_educationLesson) {
            $Previous_educationLesson_slug = "/tradegeek/{$educationTopic->name_topic}/{$educationCourse->course_slug}/{$Previous_educationLesson->slug_lesson}";
            $Previous_educationLesson_name = $Previous_educationLesson->name_lesson;
        } else {
            $Previous_educationModule = EducationModule::where('sort_id', $educationModule->sort_id - 1)
                ->where('education_course_id', $educationCourse->id)
                ->where('delete_flg', 0)
                ->first();

            $Previous_Module_educationLesson = $Previous_educationModule
                ? EducationLesson::where('education_module_id', $Previous_educationModule->id)
                    ->where('delete_flg', 0)
                    ->orderBy('sort_id', 'desc')
                    ->first()
                : null;

            $Previous_educationLesson_slug = $Previous_Module_educationLesson
                ? "/tradegeek/{$educationTopic->name_topic}/{$educationCourse->course_slug}/{$Previous_Module_educationLesson->slug_lesson}"
                : null;

            $Previous_educationLesson_name = $Previous_Module_educationLesson
                ? $Previous_Module_educationLesson->name_lesson
                : null;
        }

        // For Next Lesson
        $Next_educationLesson = EducationLesson::where('sort_id', $educationLesson->sort_id + 1)
            ->where('education_module_id', $educationModule->id)
            ->where('delete_flg', 0)
            ->first();

        if ($Next_educationLesson) {
            $Next_educationLesson_slug = "/tradegeek/{$educationTopic->name_topic}/{$educationCourse->course_slug}/{$Next_educationLesson->slug_lesson}";
            $Next_educationLesson_name = $Next_educationLesson->name_lesson;
        } else {
            $Next_educationModule = EducationModule::where('sort_id', $educationModule->sort_id + 1)
                ->where('education_course_id', $educationCourse->id)
                ->where('delete_flg', 0)
                ->first();

            $Next_Module_educationLesson = $Next_educationModule
                ? EducationLesson::where('education_module_id', $Next_educationModule->id)
                    ->where('delete_flg', 0)
                    ->orderBy('sort_id', 'asc')
                    ->first()
                : null;

            $Next_educationLesson_slug = $Next_Module_educationLesson
                ? "/tradegeek/{$educationTopic->name_topic}/{$educationCourse->course_slug}/{$Next_Module_educationLesson->slug_lesson}"
                : null;

            $Next_educationLesson_name = $Next_Module_educationLesson
                ? $Next_Module_educationLesson->name_lesson
                : null;
        }

       

        if (Auth::check()) {
            $user = Auth::user();

            $user_auth = User::with('userInformation')->find($user->id);

            $numhashed_id = numhash($user->id);
            $userInfo = $user_auth->userInformation;
            $user_communitrade_profile_url = $user_auth->CommuniTrade_Profile;
            $parsedUrl = parse_url($user_communitrade_profile_url, PHP_URL_PATH);
            $public_uid = basename($parsedUrl);
            $user_communitrade_id = $user_auth->CommuniTrade_ID;

            // ✅ Add your session cookies here
            $cookies = config('services.communitytrade.cookies');

            // 🔧 Fetch community info with required cookies (authenticated request)
            $responseCommunity = Http::withHeaders([
                'Cookie' => $cookies
            ])->get("https://communitrade.tradersunited.org/internal_api/profiles/$public_uid?page_name=profile_view");

            $communityInfo = $responseCommunity->successful() ? $responseCommunity->json() : null;

            // Fetch gamification info directly without caching
            $responseGamification = Http::get("https://communitrade.tradersunited.org/internal_api/gamification/members?member_ids[]=$user_communitrade_id");
            $comunitradeGamification = $responseGamification->successful() ? $responseGamification->json() : null;

            
            $knownCommunityMemberId = $responseCommunity['id'];

            $name = $responseCommunity['name'] ?? null;

            $encodedName = urlencode($name);


            $cookies = config('services.communitytrade.cookies');


            $responseCourseTrack = "https://communitrade.tradersunited.org/internal_api/courses/1330902/students?page=1&query=$encodedName";

            $response = Http::withHeaders([
                'Cookie' => $cookies
            ])->get($responseCourseTrack);

            $matchedStudent = null;

            if ($response->successful()) {
                $comunitradeCourseTrack = $response->json();

                // Loop through records to find the match
                foreach ($comunitradeCourseTrack['records'] as $student) {
                    if ($student['community_member_id'] == $knownCommunityMemberId) {
                        $matchedStudent = $student;
                        break;
                    }
                }
            } else {
                $comunitradeCourseTrack = null;
            }
            
            $isLessonCompleted = DB::table('user_course_progress')
                ->where([
                    'user_id' => $user->id,
                    'education_course_id' => $educationCourse->id,
                    'education_module_id' => $educationModule->id,
                    'education_lesson_id' => $educationLesson->id,
                    'education_topic_id' => $educationTopic->id,
                    'delete_flg' => 0,
                ])->value('is_completed') == 1;

            // Determine if user has unmet prerequisites (any previous lessons in course)
            $priorModuleIds = EducationModule::where('education_course_id', $educationCourse->id)
                ->where('delete_flg', 0)
                ->where('sort_id', '<', $educationModule->sort_id)
                ->pluck('id');

            $lessonIdsInPriorModules = EducationLesson::whereIn('education_module_id', $priorModuleIds)
                ->where('delete_flg', 0)
                ->pluck('id');

            $lessonIdsInSameModuleBefore = EducationLesson::where('education_module_id', $educationModule->id)
                ->where('delete_flg', 0)
                ->where('sort_id', '<', $educationLesson->sort_id)
                ->pluck('id');

            $requiredLessonIds = $lessonIdsInPriorModules->merge($lessonIdsInSameModuleBefore)->unique()->values();
            $requiredCount = $requiredLessonIds->count();

            $completedCount = $requiredCount > 0
                ? DB::table('user_course_progress')
                    ->where('user_id', $user->id)
                    ->whereIn('education_lesson_id', $requiredLessonIds)
                    ->where('is_completed', 1)
                    ->where('delete_flg', 0)
                    ->count()
                : 0;

            $hasUnmetPrereqs = $requiredCount > 0 && $completedCount < $requiredCount;

            // Calculate course progress from user_course_progress table
            $courseProgress = 0;
            $completedLessons = 0;
            $totalLessons = 0;
            
            if ($user) {
                // Get all lessons in this course
                $allCourseModules = EducationModule::where('education_course_id', $educationCourse->id)
                    ->where('delete_flg', 0)
                    ->get();
                
                $allCourseLessons = EducationLesson::whereIn('education_module_id', $allCourseModules->pluck('id'))
                    ->where('delete_flg', 0)
                    ->get();
                
                $totalLessons = $allCourseLessons->count();
                
                // Get completed lessons for this course
                $completedLessons = DB::table('user_course_progress')
                    ->where('user_id', $user->id)
                    ->where('education_course_id', $educationCourse->id)
                    ->where('is_completed', 1)
                    ->where('delete_flg', 0)
                    ->count();
                
                $courseProgress = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100, 1) : 0;
            }

            // Check if this is the last lesson in the module and if a quiz exists
            $isLastLessonInModule = false;
            $hasQuiz = false;
            $quizUrl = null;
            $hasPassedQuiz = false;
            $showTakeQuiz = false;
            $allModuleLessonsCompleted = false;

            // Check if this is the last lesson in the current module
            // Method 1: Check if there's no next lesson in the same module
            $nextLessonInSameModule = EducationLesson::where('sort_id', $educationLesson->sort_id + 1)
                ->where('education_module_id', $educationModule->id)
                ->where('delete_flg', 0)
                ->first();
            
            // Method 2: Get the last lesson by sort_id in this module
            $lastLessonInModule = EducationLesson::where('education_module_id', $educationModule->id)
                ->where('delete_flg', 0)
                ->orderBy('sort_id', 'desc')
                ->first();

            // If there's no next lesson in the same module, we're on the last lesson
            if (!$nextLessonInSameModule || ($lastLessonInModule && $lastLessonInModule->id == $educationLesson->id)) {
                $isLastLessonInModule = true;
                
                // DEBUG: Log last lesson detection
                Log::info('Last lesson detection', [
                    'current_lesson_id' => $educationLesson->id,
                    'current_lesson_sort_id' => $educationLesson->sort_id,
                    'module_id' => $educationModule->id,
                    'next_lesson_in_same_module' => $nextLessonInSameModule ? 'YES' : 'NO',
                    'last_lesson_in_module_id' => $lastLessonInModule ? $lastLessonInModule->id : 'NONE',
                    'is_last_lesson' => 'YES'
                ]);

                // Check if all lessons in this module are completed
                $allLessonsInModule = EducationLesson::where('education_module_id', $educationModule->id)
                    ->where('delete_flg', 0)
                    ->get();

                $completedLessonsInModule = DB::table('user_course_progress')
                    ->where('user_id', $user->id)
                    ->where('education_module_id', $educationModule->id)
                    ->where('education_course_id', $educationCourse->id)
                    ->where('is_completed', 1)
                    ->where('delete_flg', 0)
                    ->pluck('education_lesson_id')
                    ->toArray();

                // Check if all lessons in module are completed (including current)
                $allModuleLessonsCompleted = $allLessonsInModule->count() > 0 && 
                    count($completedLessonsInModule) === $allLessonsInModule->count();

                // Check if quiz exists for this module
                // Try to find quiz by module_id first (most specific)
                $quiz = EducationQuiz::where('education_module_id', $educationModule->id)
                    ->where('delete_flg', 0)
                    ->first();
                
                // DEBUG: Log what we're looking for
                Log::info('Quiz lookup for module', [
                    'module_id' => $educationModule->id,
                    'course_id' => $educationCourse->id,
                    'topic_id' => $educationTopic->id,
                    'quiz_found_by_module' => $quiz ? 'YES' : 'NO'
                ]);
                
                // If not found, try with course and topic as well
                if (!$quiz) {
                    $quiz = EducationQuiz::where('education_module_id', $educationModule->id)
                        ->where('education_course_id', $educationCourse->id)
                        ->where('delete_flg', 0)
                        ->first();
                    Log::info('Quiz lookup attempt 2', ['quiz_found' => $quiz ? 'YES' : 'NO']);
                }
                
                // If still not found, try just with course_id (in case topic/module matching is off)
                if (!$quiz) {
                    $quiz = EducationQuiz::where('education_course_id', $educationCourse->id)
                        ->where('delete_flg', 0)
                        ->first();
                    Log::info('Quiz lookup attempt 3', ['quiz_found' => $quiz ? 'YES' : 'NO']);
                }

                if ($quiz) {
                    $hasQuiz = true;
                    $quizUrl = "/tradegeek/{$educationTopic->name_topic}/{$educationCourse->course_slug}/quiz/" . numhash($educationModule->id);
                    
                    // Check if user has passed the quiz
                    $latestAttempt = EducationQuizAttempt::where('education_quiz_id', $quiz->id)
                        ->where('user_id', $user->id)
                        ->orderBy('created_date', 'desc')
                        ->first();

                    $hasPassedQuiz = $latestAttempt && $latestAttempt->is_passed;

                    // Don't show "Take Quiz" button - instead show "Complete Lesson" button
                    // After completing lesson, user will be redirected to quiz
                    $showTakeQuiz = false;
                }
            }

            return view($view, [
                'title' => "TradersUnited - $educationLesson->meta_title",
                'user_id' => $numhashed_id,
                'user' => $user_auth,
                'userInfo' => $userInfo,
                'meta_description' => $educationLesson->meta_description,
                'last_loggin' => $user->Loggin_start,
                'communityInfo' => $communityInfo,
                'comunitradeGamification' => $comunitradeGamification,
                'comunitradeCourseTrack' => $matchedStudent,
                'Topic' => $educationTopic, 
                'difficualty' => $educationLevel, 
                'course' => $educationCourse,  
                'module' => $educationModule, 
                'lesson' => $educationLesson, 
                'Previous_slug' => $Previous_educationLesson_slug, 
                'Previous_name' => $Previous_educationLesson_name, 
                'Next_slug' => $Next_educationLesson_slug, 
                'Next_name' => $Next_educationLesson_name,
                'isLessonCompleted' => $isLessonCompleted,
                'hasUnmetPrereqs' => $hasUnmetPrereqs,
                'courseProgress' => $courseProgress,
                'completedLessons' => $completedLessons,
                'totalLessons' => $totalLessons,
                'isLastLessonInModule' => $isLastLessonInModule,
                'hasQuiz' => $hasQuiz,
                'quizUrl' => $quizUrl,
                'showTakeQuiz' => $showTakeQuiz,
                'hasPassedQuiz' => $hasPassedQuiz ?? false,
                'allModuleLessonsCompleted' => $allModuleLessonsCompleted,
            ]);

        } else {
            return view($view, ['title' => "TradersUnited - $educationLesson->meta_title", 'meta_description' => $educationLesson->meta_description, 'Topic' => $educationTopic, 'difficualty' => $educationLevel, 'course' => $educationCourse,  'module' => $educationModule, 'lesson' => $educationLesson, 'Previous_slug' => $Previous_educationLesson_slug, 'Previous_name' => $Previous_educationLesson_name, 'Next_slug' => $Next_educationLesson_slug, 'Next_name' => $Next_educationLesson_name]);
        }
    }

    private function ratingBoard($view, $title, $meta_description)
    {

        $companies = rating_board_companies::orderBy('created_date', 'desc')->get();

        if(Auth::check()) {
            $user = Auth::user();

            $user_auth = User::with('userInformation')->find($user->id);

            $numhashed_id = numhash($user->id);
            $userInfo = $user_auth->userInformation;
            $user_communitrade_profile_url = $user_auth->CommuniTrade_Profile;
            $parsedUrl = parse_url($user_communitrade_profile_url, PHP_URL_PATH);
            $public_uid = basename($parsedUrl);
            $user_communitrade_id = $user_auth->CommuniTrade_ID;

            // ✅ Add your session cookies here
            $cookies = config('services.communitytrade.cookies');

            // 🔧 Fetch community info with required cookies (authenticated request)
            $responseCommunity = Http::withHeaders([
                'Cookie' => $cookies
            ])->get("https://communitrade.tradersunited.org/internal_api/profiles/$public_uid?page_name=profile_view");

            $communityInfo = $responseCommunity->successful() ? $responseCommunity->json() : null;

            // Fetch gamification info directly without caching
            $responseGamification = Http::get("https://communitrade.tradersunited.org/internal_api/gamification/members?member_ids[]=$user_communitrade_id");
            $comunitradeGamification = $responseGamification->successful() ? $responseGamification->json() : null;

            return view($view, [
                'title' => $title,
                'meta_description' => $meta_description,
                'user_id' => $numhashed_id,
                'user' => $user_auth,
                'userInfo' => $userInfo,
                'last_loggin' => $user->Loggin_start,
                'communityInfo' => $communityInfo,
                'comunitradeGamification' => $comunitradeGamification,
                'companies' => $companies
            ]);
        } else {
            return view($view, ['title' => $title, 'meta_description' => $meta_description, 'companies' => $companies]);
        }
    }

    public function submitClaimRequest(Request $request)
    {
        try {
            $request->validate([
                'user_email' => 'required|email',
                'company_id' => 'required|string',
                'company_url' => 'required|string'
            ]);

            // Check if this email has already claimed this company
            $existingClaim = RatingBoardClaimRequest::where('user_email', $request->user_email)
                ->where('company_id', $request->company_id)
                ->first();

            if ($existingClaim) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already submitted a claim request for this company with this email address.'
                ], 400);
            }

            $claimRequest = RatingBoardClaimRequest::create([
                'user_email' => $request->user_email,
                'company_id' => $request->company_id,
                'company_url' => $request->company_url,
                'created_date' => Carbon::now('UTC')
            ]);

            // Send confirmation email
            try {
                Mail::to($request->user_email)->send(new ClaimRequestConfirmation([
                    'user_email' => $request->user_email,
                    'company_id' => $request->company_id,
                    'company_url' => $request->company_url
                ]));
            } catch (\Exception $emailError) {
                // Log email error but don't fail the request
                Log::error('Error sending claim request confirmation email: ' . $emailError->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Claim request submitted successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error in submitClaimRequest: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }
}




