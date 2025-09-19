<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Carbon;
use Egulias\EmailValidator\EmailValidator;
use Egulias\EmailValidator\Validation\RFCValidation;
use App\Mail\ContactFormSubmitted;
use App\Mail\ContactFormReceipt;
use App\Mail\MaintenancePage;
use App\Mail\EmailVerification;
use App\Mail\ResetPassword;
use App\Mail\WelcomeEmail;
use App\Mail\CommunitradeEmail;
use App\Models\User;
use App\Models\userInformation;
use App\Models\contact_us;
use App\Models\media_kit_request;
use App\Models\communitrade_log;
use App\Models\communitrade_members;
use App\Models\user_ip_address;
use App\Jobs\SendContactFormSubmittedNotification;
use App\Jobs\SendContactFormReceipt;



class FormController extends Controller
{

    public function submitForm(Request $request)
    {

        $validatedData = $request->validate([
            'company_name' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'social_media_account' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'required|string|max:1000',
            'subject' => 'required|integer',
            'tracking_link' => 'required|string|max:255'
        ]);

        $validator = new EmailValidator();
        if (!$validator->isValid($validatedData['email'], new RFCValidation())) {
            return response()->json(['error' => 'Invalid email address.'], 400);
        }

        if (!$this->isValidEmailDomain($validatedData['email'])) {
            return 1;
        }

        SendContactFormSubmittedNotification::dispatch($validatedData);
        SendContactFormReceipt::dispatch($validatedData);

        contact_us::create([
            'company_name' => $validatedData['company_name'],
            'first_name' => $validatedData['first_name'],
            'last_name' => $validatedData['last_name'],
            'email' => $validatedData['email'],
            'phone_number' => $validatedData['phone'],
            'message' => $validatedData['message'],
            'message_subject' => $validatedData['subject'],
            'social_media_account' => $validatedData['social_media_account'] ?? NULL,
            'tracking_link' => $validatedData['tracking_link'],
            'created_date' => Carbon::now('UTC')->format('Y-m-d H:i:s'),
        ]);

        return 0;

    }

    public function submitFormMaintenancePage(Request $request)
    {

        $validatedData = $request->validate([
            'email' => 'required|email',
            'page_title' => 'required|string',
            'url' => 'required|string'
        ]);

        Mail::to(config('mail.from.address'))->send(new MaintenancePage($validatedData));

        return response()->json(0);
    }

    public function EmailVerification($email, $ticket, $first_name)
    {
        Mail::to($email)->send(new EmailVerification(['email' => $email, 'token' => $ticket, 'first_name' => $first_name])); // Pass email and token separately

        return response()->json("test");
    }

    public function EmailResetPassword($email, $ticket, $first_name)
    {
        Mail::to($email)->send(new ResetPassword(['email' => $email, 'token' => $ticket, 'first_name' => $first_name])); // Pass email and token separately

        return response()->json("test");
    }

    public function VerifyEmail(Request $request)
    {
        $Ticket = $request->Token;
        $existingUser = User::where('ticket', $Ticket)
            ->where('delete_flg', 0)
            ->first();
        
        if ($existingUser) {
            $existingUserInformation = UserInformation::where('user_id', $existingUser->id)->first();

            if ($existingUser->email_verified == 1) {
                
                $existingUser->ticket = "";
                $existingUser->save();
                return 2;

            }
            $existingUser->email_verified = 1;
            $existingUser->ticket = "";

            Mail::to($existingUser->email)->send(new WelcomeEmail(['first_name' => $existingUserInformation->first_name]));
            
            $existingUser->save();
            return response()->json("test");
        }
    }

    public function submitMediaKitForm(Request $request) {

        if($request->full_name == "") {
            return 1;
        } else if($request->email == "") {
            return 2;
        } else if($request->phone == "") {
            return 3;
        }

        $now = Carbon::now()->setTimezone('UTC');

        media_kit_request::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'created_date' => $now
        ]);


        return 0;
    }

    public function circleLogin(Request $request)
    {

        $public_uid = $request->input('public_uid');

        $community_url = "https://communitrade.tradersunited.org/internal_api/profiles/$public_uid?page_name=profile_view";

        $cookies = "_circle_session=wBEs11CrNgw6AcLoLBDzXg7aLk9qclPhIL5Lni65%2F7NoHUGZh6XV24kkHfs8NA45ZUwQ2w5xriDwKWtmmLXmL%2BxcrUZbFui3Pp7xrS%2BiiHvoPUKVxXNTSuKhz9L4Cl6%2Fnu1ws3wQzTVOIuu0YqoBEnocliaA6VYydoYAFdDmAPfghe8qbwbOApBNIeypAQ%2BOwo9N2%2FE1VYgDVryfzHT%2F5Z5my9qDqQ3bmXdygW8mHicd5yL8pHF8G18u5%2BO2UYGIHPwXjhbZ%2BbbfsqOuDFp4Qb3GbRJuHBU9cxdVz56gVQ%3D%3D--j9YQeFpd7revrMHP--%2FzTmVnvIXDyoKGD5kzU3sQ%3D%3D; ahoy_visit=a8d00759-c916-4e68-bf47-cadcf0d85105; ahoy_visitor=e7449705-2054-48b0-adf6-5b6102133c28; cookies_enabled=true; skip_confirmed_password=kAqJ6uZ0Ve72foAOxJlQPK4MXytB9c%2B3oLuj351IoNZUHlvT9gViyPRc1Fg4tLGLcMQ2dAff3Av%2FMkUnmXdju9TH3Cuss3hU7BuPl8Yf%2Bg1EpYo%3D--jzWvKGBDVIWxRFTn--S0oQKYrAZ0BLe9c9eAepoQ%3D%3D; user_session_identifier=Ng8xMm4eYL76DNclXsFAYvJhxQ25pJrmN0mm5S%2F2%2Frhq6OqIasP8xvnhON7XvPurlNfCHQX5pr8hfyli8Ue5e12AR1zT3JzTGsi4e%2B9nffjBxn8uRqwPG7lRvl%2B6lO0VHkHFotT0f%2FRgVqWsTfU4Pb9tdwGMWLx20ckOhpFLST05OxH68h2ukoE36475rkzTbCSXxqC5RzOrSmYxYPJCpcW8GbcG3hZ8%2BS2Xn9oJqsT5warX8rKxY76aS0aJHyC%2BOtNha7mi4XnQMeLNdw%3D%3D--QGam0mjefC5XgyL2--ssn1ebe6sbepIej0XGLF1A%3D%3D";

        $response = Http::withHeaders([
            'Cookie' => $cookies,
        ])->get($community_url);

        $communityInfo = $response->successful() ? $response->json() : null;

        

        if ($communityInfo && isset($communityInfo['id'])) {

            $communitrade_id = $communityInfo['id'];
            $authenticatedUser = User::where('CommuniTrade_ID', $communitrade_id)->first();
            $existingMemberProfile = userInformation::where('user_id', $authenticatedUser->id)->first();

            try {
                if (isset($_SERVER['HTTP_CF_CONNECTING_IP'])) {
                    $real_ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
                } else {
                    $real_ip = $request->ip();
                }

                if (strpos($real_ip, ':') !== false && isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
                    $real_ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
                }

                if (!empty($real_ip)) {
                    $existingRecord = user_ip_address::where('user_email', $authenticatedUser->email)
                        ->where('user_ip', $real_ip)
                        ->first();

                    if (!$existingRecord) {

                        user_ip_address::create([
                            'user_id' => $authenticatedUser->id,
                            'user_email' => $authenticatedUser->email,
                            'user_ip' => $real_ip,
                            'ip_country' => "none",
                            'controller' => 0,
                            'created_date' => Carbon::now('UTC')->toDateTimeString(),
                            'last_login_date' => Carbon::now('UTC')->toDateTimeString(),
                            'last_visit' => Carbon::now('UTC')->toDateTimeString()
                        ]);

                        
                    } else {
                        $existingRecord->update([
                            'last_visit' => Carbon::now('UTC')->toDateTimeString()
                        ]);
                    }
                }
            } catch (\Exception $e) {
                \Log::error('Failed to fetch IP or geolocation data: ' . $e->getMessage());
            }


            $responseGamification = Http::get("https://communitrade.tradersunited.org/internal_api/gamification/members?member_ids[]=$communitrade_id");
            $gamification = $responseGamification->successful() ? $responseGamification->json() : null;

            $url = "https://communitrade.tradersunited.org/internal_api/activity_scores/activity_scores?community_member_ids[]=$communitrade_id";
            
            $responseActivityScores = Http::withHeaders([
                'Cookie' => $cookies,
            ])->get($url);

            $activityScores = $responseActivityScores->successful() ? $responseActivityScores->json() : null;

            $result = [
                'admin' => $communityInfo['admin'] ?? null,
                'avatar_url' => $communityInfo['avatar_url'] ?? null,
                'bio' => $communityInfo['bio'] ?? null,
                'comment_count' => $communityInfo['comments_count'] ?? null,
                'headline' => $communityInfo['headline'] ?? null,
                'id' => $communityInfo['id'] ?? null,
                'invitation_status' => $communityInfo['invitation_status'] ?? null,
                'is_deleted' => $communityInfo['is_deleted'] ?? null,
                'last_seen_at' => $communityInfo['last_seen_at'] ?? null,
                'locale' => $communityInfo['locale'] ?? null,
                'member_since' => $communityInfo['member_since'] ?? null,
                'member_tags' => collect($communityInfo['member_tags'] ?? [])->pluck('id')->all(),
                'moderator' => $communityInfo['moderator'] ?? null,
                'name' => $communityInfo['name'] ?? null,
                'posts_count' => $communityInfo['posts_count'] ?? null,
                'profile_confirmed_at' => $communityInfo['profile_confirmed_at'] ?? null,
                'What interests you in joining TRU?' =>collect($communityInfo['profile_fields']['not_visible'] ?? [])
                ->firstWhere('label', 'What interests you in joining TRU?')['community_member_profile_field']['display_value'] ?? null,
                'Bio' => collect($communityInfo['profile_fields']['visible'] ?? [])
                    ->firstWhere('label', 'Bio')['community_member_profile_field']['display_value'] ?? null,
                'Trading Experience' => collect($communityInfo['profile_fields']['visible'] ?? [])
                    ->firstWhere('label', 'Trading Experience')['community_member_profile_field']['display_value'][0] ?? null,
                'profile_url' => $communityInfo['profile_url'] ?? null,
                'public_uid' => $communityInfo['public_uid'] ?? null,
                'spaces_count' => $communityInfo['spaces_count'] ?? null,
                'type' => $communityInfo['type'] ?? null,
                'current_level' => $gamification[0]['current_level'] ?? null,
                'current_level_name' => $gamification[0]['current_level_name'] ?? null,
                'level_progress' => $gamification[0]['level_progress'] ?? null,
                'points_to_next_level' => $gamification[0]['points_to_next_level'] ?? null,
                'total_points' => $gamification[0]['total_points'] ?? null,
                'activity_score' => $activityScores[0]['activity_score']['score'] ?? 0,
                'presence' => $activityScores[0]['score_breakdown'][0]['score'] ?? 0,
                'contribution' => $activityScores[0]['score_breakdown'][1]['score'] ?? 0,
                'participation' => $activityScores[0]['score_breakdown'][2]['score'] ?? 0
                
            ];

            $existingMemberProfile->displayed_name = $communityInfo['name'] ?? null;
            $existingMemberProfile->save();

            $existingMember = communitrade_members::where('communitrade_id', $communityInfo['id'])->first();


            if ($existingMember) {

                $existingMember->public_uid = $communityInfo['public_uid'] ?? null;
                $existingMember->avatar_url = $communityInfo['avatar_url'] ?? null;
                $existingMember->headline = $communityInfo['headline'] ?? null;
                $existingMember->name = $communityInfo['name'] ?? null;
                $existingMember->bio = $communityInfo['bio'] ?? null;
                $existingMember->is_admin = $communityInfo['admin'] ?? 0;
                $existingMember->is_moderator = $communityInfo['moderator'] ?? 0;
                $existingMember->is_deleted = $communityInfo['is_deleted'] ?? 0;
                $existingMember->comment_count = $communityInfo['comments_count'] ?? null;
                $existingMember->posts_count = $communityInfo['posts_count'] ?? null;
                $existingMember->spaces_count = $communityInfo['spaces_count'] ?? null;
                $existingMember->invitation_status = $communityInfo['invitation_status'] ?? null;
                $existingMember->locale = $communityInfo['locale'] ?? null;
                $existingMember->trading_experience = collect($communityInfo['profile_fields']['visible'] ?? [])
                ->firstWhere('label', 'Trading Experience')['community_member_profile_field']['display_value'][0] ?? null;
                $existingMember->gamification_current_level = $gamification[0]['current_level'] ?? null;
                $existingMember->gamification_current_level_name = $gamification[0]['current_level_name'] ?? null;
                $existingMember->gamification_level_progress = $gamification[0]['level_progress'] ?? null;
                $existingMember->gamification_points_to_next_level = $gamification[0]['points_to_next_level'] ?? null;
                $existingMember->gamification_total_points = $gamification[0]['total_points'] ?? null;
                // $existingMember->last_seen_at = $communityInfo['last_seen_at']
                // ? Carbon::parse($communityInfo['last_seen_at'])->setTimezone('UTC')->format('Y-m-d H:i:s')
                // : null;

                if (!empty($communityInfo['last_seen_at'])) {
                    $newLastSeen = Carbon::parse($communityInfo['last_seen_at'])->setTimezone('UTC');
                    $existingLastSeen = $existingMember->last_seen_at ? Carbon::parse($existingMember->last_seen_at)->setTimezone('UTC') : null;

                    // Only update if date is different or if existing is null
                    if (!$existingLastSeen || !$newLastSeen->isSameDay($existingLastSeen)) {
                        $existingMember->last_seen_at = $newLastSeen->format('Y-m-d H:i:s');
                    }
                }
                $existingMember->member_since = $communityInfo['member_since']
                ? Carbon::createFromFormat('F d, Y', $communityInfo['member_since'])->format('Y-m-d H:i:s')
                : null;
                $existingMember->profile_confirmed_at = $communityInfo['profile_confirmed_at']
                ? Carbon::parse($communityInfo['profile_confirmed_at'])->setTimezone('UTC')->format('Y-m-d H:i:s')
                : null;
                $existingMember->member_tags = implode(';', collect($communityInfo['member_tags'] ?? [])->pluck('id')->all());
                $existingMember->activity_score = $activityScores[0]['activity_score']['score'] ?? 0;
                $existingMember->presence = $activityScores[0]['score_breakdown'][0]['score'] ?? 0;
                $existingMember->contribution = $activityScores[0]['score_breakdown'][1]['score'] ?? 0;
                $existingMember->participation = $activityScores[0]['score_breakdown'][2]['score'] ?? 0;

                $existingMember->save();

                return 1;
            } else {

                $member = communitrade_members::create([
                    'communitrade_id' => $communityInfo['id'],
                    'public_uid' => $communityInfo['public_uid'] ?? null,
                    'name' => $communityInfo['name'] ?? null,
                    'avatar_url' => $communityInfo['avatar_url'] ?? null,
                    'headline' => $communityInfo['headline'] ?? null,
                    'bio' => $communityInfo['bio'] ?? null,
                    'is_admin' => $communityInfo['admin'] ?? null,
                    'is_moderator' => $communityInfo['moderator'] ?? null,
                    'is_deleted' => $communityInfo['is_deleted'] ?? null,
                    'comment_count' => $communityInfo['comments_count'] ?? null,
                    'posts_count' => $communityInfo['posts_count'] ?? null,
                    'spaces_count' => $communityInfo['spaces_count'] ?? null,
                    'invitation_status' => $communityInfo['invitation_status'] ?? null,
                    'locale' => $communityInfo['locale'] ?? null,
                    'trading_experience' => collect($communityInfo['profile_fields']['visible'] ?? [])
                    ->firstWhere('label', 'Trading Experience')['community_member_profile_field']['display_value'][0] ?? null,
                    'gamification_current_level' => $gamification[0]['current_level'] ?? null,
                    'gamification_current_level_name' => $gamification[0]['current_level_name'] ?? null,
                    'gamification_level_progress' => $gamification[0]['level_progress'] ?? null,
                    'gamification_points_to_next_level' => $gamification[0]['points_to_next_level'] ?? null,
                    'gamification_total_points' => $gamification[0]['total_points'] ?? null,
                    'last_seen_at' => $communityInfo['last_seen_at']
                    ? Carbon::parse($communityInfo['last_seen_at'])->setTimezone('UTC')->format('Y-m-d H:i:s')
                    : null,
                    'member_since' => $communityInfo['member_since']
                    ? Carbon::createFromFormat('F d, Y', $communityInfo['member_since'])->format('Y-m-d H:i:s')
                    : null,
                    'profile_confirmed_at' => $communityInfo['profile_confirmed_at']
                    ? Carbon::parse($communityInfo['profile_confirmed_at'])->setTimezone('UTC')->format('Y-m-d H:i:s')
                    : null,
                    'member_tags' => implode(';', collect($communityInfo['member_tags'] ?? [])->pluck('id')->all()),
                    'activity_score' => $activityScores[0]['activity_score']['score'] ?? 0,
                    'presence' => $activityScores[0]['score_breakdown'][0]['score'] ?? 0,
                    'contribution' => $activityScores[0]['score_breakdown'][1]['score'] ?? 0,
                    'participation' => $activityScores[0]['score_breakdown'][2]['score'] ?? 0,

                ]);
                return 2;
            }
        }

        return response()->json([
            'error' => 'Failed to fetch data',
        ], 400);
    }

    public function websiteStatus(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'message' => 'User is not logged in.'
            ]);
        }

        $userInfo = userInformation::where('user_id', $user->id)->first();

        return response()->json([
            'userInfo' => $userInfo
        ]);
    }

    /**
     * Validate email domain against a list of disposable email domains.
     *
     * @param string
     * @return bool
     */
    private function isValidEmailDomain($email)
    {
        $domain = substr(strrchr($email, "@"), 1);

        $disposableDomains = Cache::remember('disposable_email_domains', 3600, function () {
            return Http::get('https://raw.githubusercontent.com/ivolo/disposable-email-domains/master/index.json')->json();
        });

        return !in_array($domain, $disposableDomains);
    }

}
