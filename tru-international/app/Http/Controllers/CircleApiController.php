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

        // Validate the email input
        $request->validate([
            'email' => 'required|email'
        ]);

        try {
            // Extract the email and other inputs from the request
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

            // Check if the email domain is in the disposable email list
            $domain = substr(strrchr($email, "@"), 1);

            // Cache the disposable email domains list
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

            // Send invitation to Circle API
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

                // Set `referred_by` to null if $referer_id is "none"
                $referredBy = $referer_id === 'none' ? null : $referer_id;

                // Handle if the user has already been invited
                if ($responseData['message'] === 'This user has been invited to the community.') {
                    // Create or update the user in the database
                    $circle_id = $responseData['community_member']['id'];
                    $circle_name = $responseData['community_member']['name'];
                    $circle_profile = $responseData['community_member']['profile_url'];

                    // Making the API request with cookies
                    $apiUrl = "https://communitrade.tradersunited.org/internal_api/community_members/$circle_id?";
                    \Log::info('API URL: ' . $apiUrl); // Log the API URL

                    $cookies = config('services.communitytrade.cookies');

                    // Prepare the body for the API request
                    $body = [
                        "community_member" => [
                            "is_flagged" => null
                        ],
                        "member_tag_ids" => [
                            96508
                        ]
                    ];

                    // Make the PUT request with the body
                    $response = Http::withHeaders([
                        'Cookie' => $cookies
                    ])->put($apiUrl, $body); // Use put method to send the body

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

                    $userInfo = UserInformation::updateOrCreate(
                        ['user_id' => $user->id],
                        [
                            'first_name' => $first_name,
                            'last_name' => $last_name,
                            'displayed_name' => $first_name . ' ' . $last_name,
                            'verification_status' => 0
                        ]
                    );

                    // Activate pending users on the firm server if this is a new user
                    if ($user->wasRecentlyCreated) {
                        $this->activatePendingUsers($email);
                    }

                    return response()->json([
                        'message' => 'This user has been invited to the community.',
                        'data' => $responseData
                    ], 200);
                }
                // Handle if the user is already a member
                else if ($responseData['message'] === 'This user is already a member of this community.') {
                    // Check if the user exists in the local database
                    $user = User::where('email', $email)->first();

                    if (!$user) {
                        // If user not found, create a new user
                        $circle_id = $responseData['community_member']['id'];
                        $circle_name = $responseData['community_member']['name'];
                        $circle_profile = $responseData['community_member']['profile_url'];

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
                            'CommuniTrade_ID' => $circle_id,
                            'CommuniTrade_Email' => $email,
                            'CommuniTrade_Name' => $circle_name,
                            'CommuniTrade_Profile' => $circle_profile,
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

                        // Activate pending users on the firm server for new user
                        $this->activatePendingUsers($email);
                    }else {
                        // If user exists, increment the no_attempt column
                        $user->increment('no_attempt');
                    }

                    return response()->json([
                        'message' => 'This user is already a member of this community.',
                        'data' => $responseData
                    ], 200);
                }
            }
            // Handle failed response
            $errorMessage = $response->json() ?? 'Unknown error occurred';
            return response()->json(['message' => 'Failed to send invitation.', 'error' => $errorMessage], 400);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Internal Server Error', 'error' => $e->getMessage()], 500);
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
