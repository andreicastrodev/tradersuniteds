<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\userInformation;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;

class userStatusController extends Controller
{
    public function websiteStatus(Request $request)
    {
        $email = $request->input('email');

        $user = User::where('email', $email)
            ->where('delete_flg', 0)
            ->first();

        if ($user) {
            $UserCommunitradeLog = communitrade_log::where('user_id', $user->id)->first();

            if ($UserCommunitradeLog) {
                return 1;
            } else {
                $existingUserInformation = UserInformation::where('user_id', $user->id)->first();
                communitrade_log::create([
                    'user_id' => $user->id,
                    'communitrade_first_log' => now() 
                ]);

                Mail::to($email)->send(new CommunitradeEmail(['first_name' => $existingUserInformation->first_name]));

                return 0;
            }
        } else {
            return 2;
        }
    }
}
    