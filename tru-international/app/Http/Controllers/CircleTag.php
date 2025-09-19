<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Carbon;
use App\Models\User;
use App\Models\userInformation;


class CircleTag extends Controller
{
    public function fully_verified_user()
    {
        // Fetch all users with their associated userInformation where verification_status = 3
        $users = User::whereHas('userInformation', function($query) {
            $query->where('verification_status', 3);
        })->with('userInformation')->get();

        // Initialize a response array to store results
        $responseArray = [];

        // Loop through each user and access the CommuniTrade_Profile field
        foreach ($users as $user) {
            $user_communitrade_publicid = $user->CommuniTrade_Profile ?? null;
            $user_communitrade_id = $user->CommuniTrade_ID;

            $pattern = '/\/u\/([a-zA-Z0-9]+)/';
            if (preg_match($pattern, $user_communitrade_publicid, $matches)) {
                $public_id = $matches[1];
                $community_url = "https://communitrade.tradersunited.org/internal_api/profiles/$public_id?page_name=profile_view";

                $cookies = '_circle_session=wBEs11CrNgw6AcLoLBDzXg7aLk9qclPhIL5Lni65%2F7NoHUGZh6XV24kkHfs8NA45ZUwQ2w5xriDwKWtmmLXmL%2BxcrUZbFui3Pp7xrS%2BiiHvoPUKVxXNTSuKhz9L4Cl6%2Fnu1ws3wQzTVOIuu0YqoBEnocliaA6VYydoYAFdDmAPfghe8qbwbOApBNIeypAQ%2BOwo9N2%2FE1VYgDVryfzHT%2F5Z5my9qDqQ3bmXdygW8mHicd5yL8pHF8G18u5%2BO2UYGIHPwXjhbZ%2BbbfsqOuDFp4Qb3GbRJuHBU9cxdVz56gVQ%3D%3D--j9YQeFpd7revrMHP--%2FzTmVnvIXDyoKGD5kzU3sQ%3D%3D; ahoy_visit=a8d00759-c916-4e68-bf47-cadcf0d85105; ahoy_visitor=e7449705-2054-48b0-adf6-5b6102133c28; cookies_enabled=true; skip_confirmed_password=kAqJ6uZ0Ve72foAOxJlQPK4MXytB9c%2B3oLuj351IoNZUHlvT9gViyPRc1Fg4tLGLcMQ2dAff3Av%2FMkUnmXdju9TH3Cuss3hU7BuPl8Yf%2Bg1EpYo%3D--jzWvKGBDVIWxRFTn--S0oQKYrAZ0BLe9c9eAepoQ%3D%3D; user_session_identifier=Ng8xMm4eYL76DNclXsFAYvJhxQ25pJrmN0mm5S%2F2%2Frhq6OqIasP8xvnhON7XvPurlNfCHQX5pr8hfyli8Ue5e12AR1zT3JzTGsi4e%2B9nffjBxn8uRqwPG7lRvl%2B6lO0VHkHFotT0f%2FRgVqWsTfU4Pb9tdwGMWLx20ckOhpFLST05OxH68h2ukoE36475rkzTbCSXxqC5RzOrSmYxYPJCpcW8GbcG3hZ8%2BS2Xn9oJqsT5warX8rKxY76aS0aJHyC%2BOtNha7mi4XnQMeLNdw%3D%3D--QGam0mjefC5XgyL2--ssn1ebe6sbepIej0XGLF1A%3D%3D';

                $response = Http::withHeaders([
                    'Cookie' => $cookies,
                ])->get($community_url);

                if ($response->successful()) {
                    $communityInfo = $response->json();

                    // Extract member tag IDs from the response
                    $memberTagIds = collect($communityInfo['member_tags'] ?? [])->pluck('id')->toArray();

                    // Replace '96508' and '96506' with '96507'
                    $memberTagIds = array_map(function ($tagId) {
                        return in_array($tagId, [96508, 96506]) ? 96507 : $tagId;
                    }, $memberTagIds);

                    // Ensure the array values are properly reindexed
                    $memberTagIds = array_values($memberTagIds);

                    // Add '96507' if it doesn't already exist
                    if (!in_array(96507, $memberTagIds)) {
                        $memberTagIds[] = 96507;
                    }

                    // Prepare the API URL
                    $apiUrl = "https://communitrade.tradersunited.org/internal_api/community_members/$user_communitrade_id";
                    \Log::info('API URL: ' . $apiUrl);

                    // Prepare the request body
                    $body = [
                        "community_member" => [
                            "is_flagged" => null
                        ],
                        "member_tag_ids" => $memberTagIds
                    ];

                    // Make the PUT request with headers
                    $updateResponse = Http::withHeaders([
                        'Cookie' => $cookies
                    ])->put($apiUrl, $body);

                    // Handle the update response
                    if ($updateResponse->successful()) {
                        $communityMemberData = $updateResponse->json();
                        $responseArray[] = ['message' => 'User updated successfully', 'user' => $user];
                    } else {
                        \Log::error('Update API request failed with status: ' . $updateResponse->status());
                        $responseArray[] = ['message' => 'Failed to update user tags.', 'user' => $user];
                    }
                } else {
                    // Handle the initial API response failure
                    \Log::error('Initial API request failed with status: ' . $response->status());
                    $responseArray[] = ['message' => 'Failed to fetch community info.', 'user' => $user];
                }

            } else {
                $responseArray[] = ['message' => "Public ID not found for User ID: {$user->id}", 'user' => $user];
            }
        }

        // Return the results for all users
        return response()->json($responseArray, 200);
    }

}

