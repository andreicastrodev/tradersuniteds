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
                'Authorization' => 'Token oNc3JUjg3jVtWysNbNEaSYeU'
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

                    $cookies = '_circle_session=wBEs11CrNgw6AcLoLBDzXg7aLk9qclPhIL5Lni65%2F7NoHUGZh6XV24kkHfs8NA45ZUwQ2w5xriDwKWtmmLXmL%2BxcrUZbFui3Pp7xrS%2BiiHvoPUKVxXNTSuKhz9L4Cl6%2Fnu1ws3wQzTVOIuu0YqoBEnocliaA6VYydoYAFdDmAPfghe8qbwbOApBNIeypAQ%2BOwo9N2%2FE1VYgDVryfzHT%2F5Z5my9qDqQ3bmXdygW8mHicd5yL8pHF8G18u5%2BO2UYGIHPwXjhbZ%2BbbfsqOuDFp4Qb3GbRJuHBU9cxdVz56gVQ%3D%3D--j9YQeFpd7revrMHP--%2FzTmVnvIXDyoKGD5kzU3sQ%3D%3D; ahoy_visit=a8d00759-c916-4e68-bf47-cadcf0d85105; ahoy_visitor=e7449705-2054-48b0-adf6-5b6102133c28; cookies_enabled=true; skip_confirmed_password=kAqJ6uZ0Ve72foAOxJlQPK4MXytB9c%2B3oLuj351IoNZUHlvT9gViyPRc1Fg4tLGLcMQ2dAff3Av%2FMkUnmXdju9TH3Cuss3hU7BuPl8Yf%2Bg1EpYo%3D--jzWvKGBDVIWxRFTn--S0oQKYrAZ0BLe9c9eAepoQ%3D%3D; user_session_identifier=Ng8xMm4eYL76DNclXsFAYvJhxQ25pJrmN0mm5S%2F2%2Frhq6OqIasP8xvnhON7XvPurlNfCHQX5pr8hfyli8Ue5e12AR1zT3JzTGsi4e%2B9nffjBxn8uRqwPG7lRvl%2B6lO0VHkHFotT0f%2FRgVqWsTfU4Pb9tdwGMWLx20ckOhpFLST05OxH68h2ukoE36475rkzTbCSXxqC5RzOrSmYxYPJCpcW8GbcG3hZ8%2BS2Xn9oJqsT5warX8rKxY76aS0aJHyC%2BOtNha7mi4XnQMeLNdw%3D%3D--QGam0mjefC5XgyL2--ssn1ebe6sbepIej0XGLF1A%3D%3D';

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
}
