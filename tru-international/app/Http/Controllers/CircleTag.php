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

                $cookies = config('services.communitytrade.cookies');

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

