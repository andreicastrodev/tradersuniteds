<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Carbon;
use App\Models\userActivityLog;
use App\Models\User;
use App\Models\userInformation;

use Egulias\EmailValidator\EmailValidator;
use Egulias\EmailValidator\Validation\RFCValidation;
use WillDurand\Email\DomainBlacklist\Validator\BlacklistValidator; // Ensure correct namespace


class CircleApiController extends Controller
{

    public function request_invitation()
    {   
        return view('auth/communitrade_registration', ['title' => 'TradersUnited - Registration', 'meta_description' => 'Sign up to TradersUnited and enjoy unparallel trading resources, benefits, and support. Registration only takes a minute!']);
    }

    
    public function send_invitation(Request $request)
    {
        $isCommuniTradeEnabled = config('services.communitytrade.enabled');

        // Validate the email input
        $request->validate([
            'email' => 'required|email'
        ]);

        try {
            // Extract inputs
            $email = $request->input('email');
            $first_name = $request->input('first_name');
            $last_name = $request->input('last_name');
            $password = $request->input('password');
            $referer_id = $request->input('referer_id');
            $tracking_link = $request->input('tracking_link');

            // Validate email syntax
            $validator = new EmailValidator();
            if (!$validator->isValid($email, new RFCValidation())) {
                return response()->json(['error' => 'Invalid email address.'], 400);
            }

            // Check disposable email domain
            $domain = substr(strrchr($email, "@"), 1);

            $disposableDomains = Cache::remember('disposable_email_domains', 3600, function () {
                $response = Http::get('https://raw.githubusercontent.com/ivolo/disposable-email-domains/master/index.json');
                return $response->json();
            });

            if (in_array($domain, $disposableDomains)) {
                return response()->json([
                    'message' => 'This email is disposable.',
                    'data' => 3
                ], 200);
            }

            // =====================================================
            // 🚨 EARLY RETURN — COMMUNITRADE DISABLED (TEST MODE)
            // =====================================================
            if (!$isCommuniTradeEnabled) {

                \Log::info('CommuniTrade disabled. Skipping Circle API.', [
                    'email' => $email
                ]);

                // 🚫 Prevent duplicate email
                if (User::where('email', $email)->exists()) {
                    if (User::where('email', $email)->exists()) {
                        return response()->json([
                            'data' => [
                                'message' => 'This user is already a member of this community.'
                            ]
                        ], 200);
                    }
                }

                $referredBy = $referer_id === 'none' ? null : $referer_id;

                $user = User::create([
                    'email' => $email,
                    'password' => bcrypt($password),
                    'email_verified' => 0,
                    'user_flg' => 0,
                    'ad_subchannel' => 0,
                    'tracking_link' => $tracking_link,
                    'block_flg' => 0,
                    'delete_flg' => 0,
                    'created_user' => 0,
                    'updated_user' => 0,
                    'membership_type' => 1,
                    'referred_by' => $referredBy,
                    'updated_date' => Carbon::now(),
                    'created_date' => Carbon::now(),
                ]);

                UserInformation::create([
                    'user_id' => $user->id,
                    'first_name' => $first_name,
                    'last_name' => $last_name,
                    'displayed_name' => $first_name . ' ' . $last_name,
                    'verification_status' => 0
                ]);

                $this->activatePendingUsers($email);

                return response()->json([
                    'data' => [
                        'message' => 'This user has been invited to the community.'
                    ],
                    'redirect' => '/'
                ], 200);
            }


            // =====================================================
            // ✅ COMMUNITRADE ENABLED (PRODUCTION MODE)
            // =====================================================

            $response = Http::withHeaders([
                'Authorization' => 'Token KMn36NzW8CcdThmcdkv5YCeLRyN2WFDX'
            ])->post('https://app.circle.so/api/v1/community_members', [
                'email' => $email,
                'name' => $first_name . ' ' . $last_name,
                'password' => addslashes($password),
                'community_id' => 133125,
                'skip_invitation' => true
            ]);

            if ($response->successful()) {
                $responseData = $response->json();
                $referredBy = $referer_id === 'none' ? null : $referer_id;

                // User invited
                if ($responseData['message'] === 'This user has been invited to the community.') {

                    $circle_id = $responseData['community_member']['id'];
                    $circle_name = $responseData['community_member']['name'];
                    $circle_profile = $responseData['community_member']['profile_url'];

                    $apiUrl = "https://communitrade.tradersunited.org/internal_api/community_members/$circle_id?";
                    $cookies = config('services.communitytrade.cookies');

                    Http::withHeaders([
                        'Cookie' => $cookies
                    ])->put($apiUrl, [
                        "community_member" => ["is_flagged" => null],
                        "member_tag_ids" => [96508]
                    ]);

                    $user = User::updateOrCreate(
                        ['email' => $email],
                        [
                            'password' => bcrypt($password),
                            'email_verified' => 0,
                            'ad_subchannel' => 0,
                            'tracking_link' => $tracking_link,
                            'user_flg' => 0,
                            'block_flg' => 0,
                            'delete_flg' => 0,
                            'created_user' => 0,
                            'updated_user' => 0,
                            'membership_type' => 1,
                            'referred_by' => $referredBy,
                            'CommuniTrade_ID' => $circle_id,
                            'CommuniTrade_Email' => $email,
                            'CommuniTrade_Name' => $circle_name,
                            'CommuniTrade_Profile' => $circle_profile,
                            'updated_date' => Carbon::now(),
                            'created_date' => Carbon::now()
                        ]
                    );

                    UserInformation::updateOrCreate(
                        ['user_id' => $user->id],
                        [
                            'first_name' => $first_name,
                            'last_name' => $last_name,
                            'displayed_name' => $first_name . ' ' . $last_name,
                            'verification_status' => 0
                        ]
                    );

                    if ($user->wasRecentlyCreated) {
                        $this->activatePendingUsers($email);
                    }

                    return response()->json([
                        'message' => 'This user has been invited to the community.',
                        'data' => $responseData
                    ], 200);
                }

                // Already a member
                if ($responseData['message'] === 'This user is already a member of this community.') {

                    $user = User::where('email', $email)->first();

                    if (!$user) {
                        $circle = $responseData['community_member'];

                        $user = User::create([
                            'email' => $email,
                            'password' => bcrypt($password),
                            'email_verified' => 0,
                            'user_flg' => 0,
                            'ad_subchannel' => 0,
                            'tracking_link' => $tracking_link,
                            'block_flg' => 0,
                            'delete_flg' => 0,
                            'created_user' => 0,
                            'updated_user' => 0,
                            'referred_by' => $referredBy,
                            'membership_type' => 1,
                            'CommuniTrade_ID' => $circle['id'],
                            'CommuniTrade_Email' => $email,
                            'CommuniTrade_Name' => $circle['name'],
                            'CommuniTrade_Profile' => $circle['profile_url'],
                            'updated_date' => Carbon::now(),
                            'created_date' => Carbon::now()
                        ]);

                        UserInformation::create([
                            'user_id' => $user->id,
                            'first_name' => $first_name,
                            'last_name' => $last_name,
                            'displayed_name' => $first_name . ' ' . $last_name,
                            'verification_status' => 0
                        ]);

                        $this->activatePendingUsers($email);
                    } else {
                        $user->increment('no_attempt');
                    }

                    return response()->json([
                        'message' => 'This user is already a member of this community.',
                        'data' => $responseData
                    ], 200);
                }
            }

            return response()->json([
                'message' => 'Failed to send invitation.',
                'error' => $response->json() ?? 'Unknown error'
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Internal Server Error',
                'error' => $e->getMessage()
            ], 500);
        }
    } 

    /**
     * Activate pending users on the firm server after successful registration
     *
     * @param string $email
     * @return void
     */
    private function activatePendingUsers($email)
    {
        $firmServerUrl = 'http://192.168.202.72:1000/api/activate-pending-users';

        Log::info('Attempting to activate pending users', [
            'email' => $email,
            'url' => $firmServerUrl
        ]);

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ])->timeout(10)->post($firmServerUrl, [
                'email' => $email
            ]);

            $httpCode = $response->status();
            
            Log::info('API response received', [
                'email' => $email,
                'http_code' => $httpCode,
                'response_body' => $response->body()
            ]);

            if ($httpCode === 200) {
                Log::info('Pending users activated successfully', [
                    'email' => $email,
                    'response' => $response->json()
                ]);
            } else {
                Log::warning('Failed to activate pending users', [
                    'email' => $email,
                    'http_code' => $httpCode,
                    'response' => $response->json()
                ]);
            }
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('Connection error activating pending users', [
                'email' => $email,
                'error' => $e->getMessage(),
                'url' => $firmServerUrl
            ]);
        } catch (\Exception $e) {
            Log::error('Error activating pending users', [
                'email' => $email,
                'error' => $e->getMessage(),
                'error_class' => get_class($e),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
}
