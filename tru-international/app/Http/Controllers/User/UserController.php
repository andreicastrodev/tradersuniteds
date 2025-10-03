<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Facades\Log;


use App\Models\User;
use App\Models\userInformation;
use App\Models\userActivityLog;

use Illuminate\Support\Facades\Session;

use Illuminate\Support\Carbon; // Import Carbon


class UserController extends Controller
{
    public function getUserInfo()
    {
        $user = Auth::user();
        $userInfo = UserInformation::where('user_id', $user->id)->first();

        $numhashed_id = numhash($user->id);
        $userId = numhash($user->id);
        $emailVerifiedAt = $user->email_verified;
        $email = $user->email;

        $userId = numhash($user->id);

        $userInfo->id = numhash($userInfo->id);
        if ($userInfo) {

            $firstName = $userInfo->first_name;
            $middleName = $userInfo->middle_name;
            $lastName = $userInfo->last_name;
        }

        return response()->json([
            'Info' => $userInfo,
            'userId' => $numhashed_id,
            'emailVerifiedAt' => $emailVerifiedAt, 
            'email' => $email,
            
        ]);
    }

    public function getUserInfo_public()
    {
        if(Auth::check()) {
            $user = Auth::user();
            $userInfo = UserInformation::where('user_id', $user->id)->first();
    
            $numhashed_id = numhash($user->id);
            $userId = numhash($user->id);
            $emailVerifiedAt = $user->email_verified;
            $email = $user->email;
    
            $userId = numhash($user->id);
    
            if ($userInfo) {
                $userInfo->id = numhash($userInfo->id);
                $firstName = $userInfo->first_name;
                $middleName = $userInfo->middle_name;
                $lastName = $userInfo->last_name;
            }
    
            return response()->json([
                'Info' => $userInfo,
                'userId' => $numhashed_id,
                'emailVerifiedAt' => $emailVerifiedAt, 
                'email' => $email,
            ]);
        } else {
            return 0;
        }
    }

    public function CircleApi()
    {
        $user = Auth::user();
        $email = $user->email;

        try {

            $response = Http::withHeaders([
                'Authorization' => 'Token KMn36NzW8CcdThmcdkv5YCeLRyN2WFDX'
            ])->post('https://app.circle.so/api/v1/community_members', [
                'email' => $email,
                'community_id' => 133125,
                'skip_invitation' => false
            ]);

            return $response->json();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    public function Update_user_info(Request $request)
    {   
        $user = Auth::user();
        $user_id = $user->id;
        $user_communitrade_id = $user->CommuniTrade_ID;
        $user_communitrade_publicid = $user->CommuniTrade_Profile;
        

        $now = Carbon::now()->setTimezone('UTC');
        $User_profile = User::where('id', $user_id)->first();

        $numhashed_id = numhash($user_id);

        $userInfo = UserInformation::where('user_id', $user_id)->first();

        if (!$userInfo) {
            $userInfo = new UserInformation();
            $userInfo->user_id = $user_id;
        }

        $userInfo->trading_experience = $request->trading_experience;
        $userInfo->first_name = $request->first_name;
        $userInfo->middle_name = $request->middle_name;
        $userInfo->last_name = $request->last_name;
        $userInfo->birth_date = $request->birth_date;
        $userInfo->phone_code = $request->phone_code;
        $userInfo->phone_number = $request->phone_number;
        $userInfo->address_line_1 = $request->address_line_1;
        $userInfo->state = $request->state;
        $userInfo->city = $request->city;
        $userInfo->country_code = $request->country_code;
        $userInfo->country = $request->country;
        $userInfo->zip_code = $request->zip_code;
        $userInfo->synchronous_flag = 1;

        $User_profile->updated_date = $now;
        $User_profile->updated_user = $user_id;

        $User_profile->save();
        $userInfo->save();

        $existingLog = userActivityLog::where('user_id', $user_id)->where('title', 'Profile Update')->first();

        if ($existingLog) {
            $existingLog->created_date = $now;
            $existingLog->save();
        } else {
            $activityLog = new userActivityLog();
            $activityLog->user_id = $user_id;
            $activityLog->title = "Profile Update";
            $activityLog->message = "Your profile information has been successfully updated.";
            $activityLog->created_date = $now;
            $activityLog->save();
        }

        if ($userInfo->verification_status !== 0) {
            return 0;
        } else {

            $userInfo->verification_status = 1;
            $userInfo->save();

            $pattern = '/\/u\/([a-zA-Z0-9]+)/';
            if (preg_match($pattern, $user_communitrade_publicid, $matches)) {
                $public_id = $matches[1];

                $community_url = "https://communitrade.tradersunited.org/internal_api/profiles/$public_id?page_name=profile_view";

                $cookies = '_circle_session=fERLG6aG7o7ZdC1XrBHs66Yasj3soGw8ZjOGM6JR19SiG0YNPSo2ZrochuquFxBDlI1AS1zsOwbRqrSHAKXhv4cjW6sfhxUoAZUzZ4IGqUAshdedlK05CiuF62imUGcsmH0VyEh8GyoS%2F1RtmaT5Sku9p3IluEu07TdgC5eiX7H3YsGU0QD2VPj7fc6qVCcQrsJdr8OO%2BWZNgSy6pqwsjIjO70EtiO0lWOjfGI0JxjHEaxI%2FFbJIT2hQBo%2BXfwcxQK9xhHI7GJbX8pIMnVjtUEeL9kK2mwSHGg0pWtoXRT4eJcaDd83ZwBv2UtRZHXbEQtXKg7cmo5iYcHOkTQToai%2FTcg%3D%3D--p0qr%2F7uSrTLciuPl--VaqN%2FuHu2eSMIAoHwG1%2Flw%3D%3D;ahoy_visit=fd262988-a89c-4e15-a7e0-20cf303e194c;ahoy_visitor=70a84a88-2990-4a79-9189-b8e6b4d9b0bf; 
                    cookies_enabled=true; 
                    skip_confirmed_password=7uPcmDnJJ8MzNb52mdLCEqtZUpYvthdM1quvPF%2F3xVmPb4OYTGTEsQn0Ec%2Fxd4wkzqyQOYGUfj4kNspT4P%2BeEq7Iewla2TFd5o40lpeo6ZHYSrg%3D--3ETYwBbW0uzdbokO--ildGSJE7cAPfL3s0GMr9Yw%3D%3D; 
                    user_session_identifier=LTMdD8WIHmadYpkafDod244iNjwK%2BNm6Yghlrpka89X7N9zsYT5Hkyuz34o%2F6y7rdRwg1GinMOFUZ8xurNBPeG7fE%2Bi09RAOsvfrWG7RG4y4WBTAIhgAaR3oCo2OC3DsnzDBe4W7fBiOm%2FpNMlpw%2BqUAmgQ63A4JyIIv4DfPQgyPtYhG0YScymMdBZenMEMA3jq3JkEHkkB6pWukQm8YDduEZ8uMeo9OWT%2F8bGnToPh7pFOPQGZIn8RwoM55N29W4m4EKpBBrv%2FSu%2B5kZA%3D%3D--EFY8y450frKwHAWA--xZxJTvmJCQ8xSMQY%2FVsRkg%3D%3D';

                $response = Http::withHeaders([
                    'Cookie' => $cookies,
                ])->get($community_url);

                if ($response->successful()) {
                    $communityInfo = $response->json();

                    $memberTagIds = collect($communityInfo['member_tags'] ?? [])->pluck('id')->toArray();

                    $memberTagIds = array_filter($memberTagIds, function ($tagId) {
                        return $tagId !== 96508;
                    });

                    $memberTagIds = array_values($memberTagIds);

                    if (!in_array(96506, $memberTagIds)) {
                        $memberTagIds[] = 96506;
                    }

                    $apiUrl = "https://communitrade.tradersunited.org/internal_api/community_members/$user_communitrade_id?";

                    \Log::info('API URL: ' . $apiUrl);

                    $body = [
                        "community_member" => [
                            "is_flagged" => null
                        ],
                        "member_tag_ids" => $memberTagIds
                    ];

                    $response = Http::withHeaders([
                        'Cookie' => $cookies
                    ])->put($apiUrl, $body);

                    if ($response->successful()) {
                        $communityMemberData = $response->json();
                        return 0;
                    } else {
                        \Log::error('API request failed with status: ' . $response->status());
                    }
                } else {
                    //     // Handle error or log the issue
                    \Log::error('API request failed with status: ' . $response->status());
                }
            } else {
                echo "Public ID not found.";
            }
        }
    }

    public function Update_user_profile_img(Request $request)
    {
        $user = Auth::user();
        $user_id = $user->id;
        $numhashed_id = numhash($user_id);
        $userInfo = UserInformation::where('user_id', $user_id)->first();
        if ($request->hasFile('profile_img')) {
            $image = $request->file('profile_img');
            $directory = '../www/profile/';
            $imageName = $numhashed_id . '_' . time() . '.' . $image->getClientOriginalExtension();
            $image->move($directory, $imageName);
            $userInfo->profile_img = $imageName;
        }
        $userInfo->save();

        return 0;
    }

    public function Update_user_password(Request $request) {

        $user = Auth::user(); // Get the authenticated user
        $user_id = $user->id;


        // Log the entire request object to inspect its contents
       
        $current_password = $request->currentPassword;
        $new_password = $request->newPassword;

        // Check if the provided current password matches the user's actual password
        if (!Hash::check($current_password, $user->password)) {
            // If the passwords don't match, return an error response
            return 1;
        }

        // If the current password is correct, update the user's password
        $user->password = Hash::make($new_password);
        $user->save();


        
        // Check if a log entry with the same user_id and title exists
        $existingLog = userActivityLog::where('user_id', $user_id)->where('title', 'Password Update')->first();

        $now = Carbon::now()->setTimezone('UTC');

        // If a matching log entry exists, update its created_date
        if ($existingLog) {
            $existingLog->created_date = $now;
            $existingLog->save();
        } else {
            // Otherwise, create a new log entry
            $activityLog = new userActivityLog();
            $activityLog->user_id = $user_id;
            $activityLog->title = "Password Update";
            $activityLog->message = "Your Password has been successfully updated.";
            $activityLog->created_date = $now; // You can use Carbon to get the current date and time
            $activityLog->save();
        }

        // Return the current password and new password in the response
        return 0;

    }

    public function UserSurvey($ActiveID)
    {
        $user = Auth::user(); // Get the authenticated user
        $user_id = $user->id;

        // Check if the user information exists in the database
        $User = User::where('id', $user_id)->first();


        // Update or set user information
        $User->survey_category = $ActiveID;

        // Save the user information
        $User->save();

        return 0;
    }

    public function UserShortProfileUpdate(Request $request)
    {
        $user = Auth::user(); // Get the authenticated user
        $user_id = $user->id;

        $numhashed_id = numhash($user_id);

        // Check if the user information exists in the database
        $userInfo = UserInformation::where('user_id', $user_id)->first();

        if (!$userInfo) {
            // If user information doesn't exist, create a new record
            $userInfo = new UserInformation();
            $userInfo->user_id = $user_id;
        }

        // Update or set user information
        $userInfo->displayed_name = $request->displayed_name;
        $userInfo->first_name = $request->first_name;
        $userInfo->last_name = $request->last_name;
        $userInfo->phone_code = $request->phone_code;
        $userInfo->phone_number = $request->phone_number;
        $userInfo->trading_experience = $request->trading_experience;
        

        $userInfo->save();

        // Set the desired time zone to Philippines
        
        // Create a Carbon instance with the specified time zone
        $now = Carbon::now()->setTimezone('UTC');

        $User_profile = User::where('id', $user_id)->first();

        $User_profile->Profile_skip = 1;
        $User_profile->updated_date = $now;
        $User_profile->updated_user = $user_id;
        

        $User_profile->save();

        // Check if a log entry with the same user_id and title exists
        $existingLog = userActivityLog::where('user_id', $user_id)->where('title', 'Profile Update')->first();

        // If a matching log entry exists, update its created_date
        if ($existingLog) {
            $existingLog->created_date = $now;
            $existingLog->save();
        } else {
            // Otherwise, create a new log entry
            $activityLog = new userActivityLog();
            $activityLog->user_id = $user_id;
            $activityLog->title = "Profile Update";
            $activityLog->message = "Your profile information has been successfully updated.";
            $activityLog->created_date = $now; // You can use Carbon to get the current date and time
            $activityLog->save();
        }

        return 0;
    }

    public function UserShortProfileUpdate_skip(Request $request)
    {
        $user = Auth::user(); // Get the authenticated user
        $user_id = $user->id;

        $numhashed_id = numhash($user_id);

        $User_profile = User::where('id', $user_id)->first();

        $User_profile->Profile_skip = 1;


        $User_profile->save();


        return 0;
    }
}


// Old Controller for updating user Personal Information

// $userInfo->verification_status = 1;

// $userInfo->save();

// // Extract the part after "/u/"
// $pattern = '/\/u\/([a-zA-Z0-9]+)/';
// if (preg_match($pattern, $user_communitrade_publicid, $matches)) {
//     $public_id = $matches[1];

//     $community_url = "https://communitrade.tradersunited.org/internal_api/profiles/$public_id?page_name=profile_view";

//     $cookies = '_circle_session=wBEs11CrNgw6AcLoLBDzXg7aLk9qclPhIL5Lni65%2F7NoHUGZh6XV24kkHfs8NA45ZUwQ2w5xriDwKWtmmLXmL%2BxcrUZbFui3Pp7xrS%2BiiHvoPUKVxXNTSuKhz9L4Cl6%2Fnu1ws3wQzTVOIuu0YqoBEnocliaA6VYydoYAFdDmAPfghe8qbwbOApBNIeypAQ%2BOwo9N2%2FE1VYgDVryfzHT%2F5Z5my9qDqQ3bmXdygW8mHicd5yL8pHF8G18u5%2BO2UYGIHPwXjhbZ%2BbbfsqOuDFp4Qb3GbRJuHBU9cxdVz56gVQ%3D%3D--j9YQeFpd7revrMHP--%2FzTmVnvIXDyoKGD5kzU3sQ%3D%3D; ahoy_visit=a8d00759-c916-4e68-bf47-cadcf0d85105; ahoy_visitor=e7449705-2054-48b0-adf6-5b6102133c28; cookies_enabled=true; skip_confirmed_password=kAqJ6uZ0Ve72foAOxJlQPK4MXytB9c%2B3oLuj351IoNZUHlvT9gViyPRc1Fg4tLGLcMQ2dAff3Av%2FMkUnmXdju9TH3Cuss3hU7BuPl8Yf%2Bg1EpYo%3D--jzWvKGBDVIWxRFTn--S0oQKYrAZ0BLe9c9eAepoQ%3D%3D; user_session_identifier=Ng8xMm4eYL76DNclXsFAYvJhxQ25pJrmN0mm5S%2F2%2Frhq6OqIasP8xvnhON7XvPurlNfCHQX5pr8hfyli8Ue5e12AR1zT3JzTGsi4e%2B9nffjBxn8uRqwPG7lRvl%2B6lO0VHkHFotT0f%2FRgVqWsTfU4Pb9tdwGMWLx20ckOhpFLST05OxH68h2ukoE36475rkzTbCSXxqC5RzOrSmYxYPJCpcW8GbcG3hZ8%2BS2Xn9oJqsT5warX8rKxY76aS0aJHyC%2BOtNha7mi4XnQMeLNdw%3D%3D--QGam0mjefC5XgyL2--ssn1ebe6sbepIej0XGLF1A%3D%3D';

//     $response = Http::withHeaders([
//         'Cookie' => $cookies,
//     ])->get($community_url);

//     if ($response->successful()) {
//         $communityInfo = $response->json();

//         // Extract IDs and convert to a comma-separated string
//         $memberTagIds = collect($communityInfo['member_tags'] ?? [])->pluck('id')->implode(',');

//         // Output the comma-separated string
//         dd($memberTagIds);
//     } else {
//         // Handle failed response
//         dd($response->status(), $response->body());
//     }
// } else {
//     echo "Public ID not found.";
// }

// // Making the API request with cookies
// $apiUrl = "https://communitrade.tradersunited.org/internal_api/community_members/$user_communitrade_id?";
// \Log::info('API URL: ' . $apiUrl); // Log the API URL

// // Prepare the body for the API request
// $body = [
//     "community_member" => [
//         "is_flagged" => null
//     ],
//     "member_tag_ids" => [
//         96506,
//         // 96507 // fully Verfied
//     ]
// ];

// // Make the PUT request with the body
// $response = Http::withHeaders([
//     'Cookie' => $cookies
// ])->put($apiUrl, $body); // Use put method to send the body

// // Handle the response from the API
// if ($response->successful()) {
//     $communityMemberData = $response->json();
//     // Do something with the response data if needed

//     return 0;
// } else {
//     // Handle error or log the issue
//     \Log::error('API request failed with status: ' . $response->status());
// }