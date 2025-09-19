<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use App\Jobs\SendResetPasswordEmail;

use Illuminate\Support\Str;
use App\Models\User;
use App\Models\userInformation;

use App\Http\Controllers\FormController;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth/forgot-password', ['title' => 'TradersUnited - Forgot Password', 'meta_description' => 'Forgot yourTradersUnited password? Reset it using your registered email here.']);
    }
    /**
     * Handle an incoming password reset link request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {

        $credentials = $request->only('email');
        $ticket = Str::random(20);
        $user = User::where('email', $credentials['email'])->first();
    
        if (!$user) {
            return 1;
        }

        $existingUserInformation = UserInformation::where('user_id', $user->id)->first();

        $user->update(['ticket' => $ticket]);

        // $formController = new FormController();
        // $response = $formController->EmailResetPassword($request->email, $ticket, $existingUserInformation->first_name);

        SendResetPasswordEmail::dispatch($request->email, $ticket, $existingUserInformation->first_name);

        return 0;
    
      
    }
}
