<?php
// helpers.php

if (!function_exists('numhash')) {
    function numhash($inNum)
    {
        return (((0x0000FFFF & $inNum) << 16) + ((0xFFFF0000 & $inNum) >> 16));
    }
}


if (!function_exists('getCustomView')) {

    function getCustomView($view, $title = '', $meta_description = '', $extra = [])
    {
        $communityInfo = null;
        $comunitradeGamification = null;
        $numhashed_id = null;
        $user_auth = null;
        $userInfo = null;
        $last_loggin = null;

        if (Auth::check()) {
            $user = Auth::user();
            $user_auth = \App\Models\User::with('userInformation')->find($user->id);

            $numhashed_id = numhash($user->id);
            $userInfo = $user_auth->userInformation ?? null;
            $last_loggin = $user->Loggin_start ?? null;

            $user_communitrade_profile_url = $user_auth->CommuniTrade_Profile ?? '';
            $parsedUrl = parse_url($user_communitrade_profile_url, PHP_URL_PATH);
            $public_uid = $parsedUrl ? basename($parsedUrl) : null;
            $user_communitrade_id = $user_auth->CommuniTrade_ID ?? null;

            if ($public_uid) {
                $cookies = config('services.communitytrade.cookies') ?? '';
                $responseCommunity = Http::withHeaders([
                    'Cookie' => $cookies
                ])->get("https://communitrade.tradersunited.org/internal_api/profiles/$public_uid?page_name=profile_view");

                $communityInfo = $responseCommunity->successful() ? $responseCommunity->json() : null;
            }

            if ($user_communitrade_id) {
                $responseGamification = Http::get("https://communitrade.tradersunited.org/internal_api/gamification/members?member_ids[]=$user_communitrade_id");
                $comunitradeGamification = $responseGamification->successful() ? $responseGamification->json() : null;
            }
        }

        $data = array_merge([
            'title' => $title,
            'meta_description' => $meta_description,
            'user_id' => $numhashed_id,
            'user' => $user_auth,
            'userInfo' => $userInfo,
            'last_loggin' => $last_loggin,
            'communityInfo' => $communityInfo,
            'comunitradeGamification' => $comunitradeGamification
        ], $extra);

        return view($view, $data);
    }
}