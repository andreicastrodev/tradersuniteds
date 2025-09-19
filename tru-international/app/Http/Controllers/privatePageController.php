<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use App\Models\userActivityLog;
use App\Models\userInformation;
use App\Models\verification_view_log;
use App\Models\verification_file;

use App\Models\User;
use Symfony\Component\HttpFoundation\File\Exception\FileNotFoundException;


class PrivatePageController extends Controller
{
    public function dashboard()
    {
        return $this->getUserView('pages.user.dashboard', 'TradersUnited - Dashboard');
    }

    public function notification()
    {
        return $this->getUserView('pages.user.notification', 'TradersUnited - Notification');
    }

    public function techhub()
    {
        return $this->getUserView('pages.user.techhub', 'TradersUnited - TechHub');
    }

    public function accountSettings()
    {
        return $this->getUserView('pages.user.account_settings', 'TradersUnited - Account Settings');
    }

    public function communitrade()
    {
        return $this->getUserView('pages.user.communitrade', 'TradersUnited - Communitrade');
    }

    public function verification(Request $request)
    {

        $user = Auth::user();

        if (!$user) {
            abort(403, "Unauthorized access.");
        }

        $file_name = $request->query('file');

        if (!$file_name) {
            abort(403, "File name is missing in the request.");
        }

        // Check if the file name exists in the verification_file table
        $verificationFile = verification_file::where('file_name', $file_name)->first();

        if (!$verificationFile) {
            abort(403, "File not found in the verification records.");
        }

        
        
        $verification_log = verification_view_log::create([
            'user_id' => $user->id,
            'file_name' => $file_name,
            'file_url' => "/user/verification/?file={$file_name}",
            'view_date' => Carbon::now()
        ]);

        if ($verificationFile->user_id == $user->id || $user->user_flg == 1) {
            return $this->viewFile($request);
        } else {
            abort(403, "Unauthorized access.");
        }
    }


    public function viewFile(Request $request)
    {
        $file_name = $request->query('file');
        $path = base_path("../www/verification_file/{$file_name}");

        return response()->file($path, [
            'Content-Type' => mime_content_type($path),
            'Content-Disposition' => 'inline; filename="' . $file_name . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate', // Prevent caching
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ]);
    }



    // public function download($user_id, $date_time, Request $request)
    // {
    //     $file_name = $request->query('file');
    //     $path = base_path("../www/verification/{$user_id}/{$date_time}/{$file_name}");

    //     // Check if the file exists
    //     if (!file_exists($path)) {
    //         abort(404, "File not found.");
    //     }

    //     // Download the file
    //     return response()->file($path, $file_name);
    // }

    private function getUserView($view, $title)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $user_auth = User::with('userInformation')->find($user->id);
        if (!$user_auth || !$user_auth->userInformation) {
            return abort(404);
        }

        $numhashed_id = numhash($user->id);
        $userInfo = $user_auth->userInformation;
        $user_communitrade_profile_url = $user_auth->CommuniTrade_Profile;
        $parsedUrl = parse_url($user_communitrade_profile_url, PHP_URL_PATH);
        $public_uid = basename($parsedUrl);
        $user_communitrade_id = $user_auth->CommuniTrade_ID;

        // ✅ Add your session cookies here
        $cookies = '_circle_session=wBEs11CrNgw6AcLoLBDzXg7aLk9qclPhIL5Lni65%2F7NoHUGZh6XV24kkHfs8NA45ZUwQ2w5xriDwKWtmmLXmL%2BxcrUZbFui3Pp7xrS%2BiiHvoPUKVxXNTSuKhz9L4Cl6%2Fnu1ws3wQzTVOIuu0YqoBEnocliaA6VYydoYAFdDmAPfghe8qbwbOApBNIeypAQ%2BOwo9N2%2FE1VYgDVryfzHT%2F5Z5my9qDqQ3bmXdygW8mHicd5yL8pHF8G18u5%2BO2UYGIHPwXjhbZ%2BbbfsqOuDFp4Qb3GbRJuHBU9cxdVz56gVQ%3D%3D--j9YQeFpd7revrMHP--%2FzTmVnvIXDyoKGD5kzU3sQ%3D%3D; ahoy_visit=a8d00759-c916-4e68-bf47-cadcf0d85105; ahoy_visitor=e7449705-2054-48b0-adf6-5b6102133c28; cookies_enabled=true; skip_confirmed_password=kAqJ6uZ0Ve72foAOxJlQPK4MXytB9c%2B3oLuj351IoNZUHlvT9gViyPRc1Fg4tLGLcMQ2dAff3Av%2FMkUnmXdju9TH3Cuss3hU7BuPl8Yf%2Bg1EpYo%3D--jzWvKGBDVIWxRFTn--S0oQKYrAZ0BLe9c9eAepoQ%3D%3D; user_session_identifier=Ng8xMm4eYL76DNclXsFAYvJhxQ25pJrmN0mm5S%2F2%2Frhq6OqIasP8xvnhON7XvPurlNfCHQX5pr8hfyli8Ue5e12AR1zT3JzTGsi4e%2B9nffjBxn8uRqwPG7lRvl%2B6lO0VHkHFotT0f%2FRgVqWsTfU4Pb9tdwGMWLx20ckOhpFLST05OxH68h2ukoE36475rkzTbCSXxqC5RzOrSmYxYPJCpcW8GbcG3hZ8%2BS2Xn9oJqsT5warX8rKxY76aS0aJHyC%2BOtNha7mi4XnQMeLNdw%3D%3D--QGam0mjefC5XgyL2--ssn1ebe6sbepIej0XGLF1A%3D%3D';

        // 🔧 Fetch community info with required cookies (authenticated request)
        $responseCommunity = Http::withHeaders([
            'Cookie' => $cookies
        ])->get("https://communitrade.tradersunited.org/internal_api/profiles/$public_uid?page_name=profile_view");

        $communityInfo = $responseCommunity->successful() ? $responseCommunity->json() : null;

        // Fetch gamification info directly without caching
        $responseGamification = Http::get("https://communitrade.tradersunited.org/internal_api/gamification/members?member_ids[]=$user_communitrade_id");
        $comunitradeGamification = $responseGamification->successful() ? $responseGamification->json() : null;

        // Fetch verification file based on user id
        $verificationFile = verification_file::where('user_id', $user->id)->get();

        $verificationFileGrouped = $verificationFile->groupBy(function($date) {
            return \Carbon\Carbon::parse($date->file_upload_date)->toDateString(); // Get only the date (YYYY-MM-DD)
        })->sortKeysDesc(); // Sort the groups by date in descending order (newest first)

        return view($view, [
            'title' => $title,
            'user_id' => $numhashed_id,
            'user' => $user_auth,
            'userInfo' => $userInfo,
            'last_loggin' => $user->Loggin_start,
            'communityInfo' => $communityInfo,
            'comunitradeGamification' => $comunitradeGamification,
            'verificationFile' => $verificationFile,
            'verificationFileGrouped' => $verificationFileGrouped
        ]);
    }


    private function shouldShowModal($user)
    {
        if (!$user->Loggin_start) {
            return true;
        }
        return Carbon::parse($user->Loggin_start)->addHours(24)->isPast();
    }
}

