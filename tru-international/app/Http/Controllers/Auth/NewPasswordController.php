<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use App\Models\User;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function create($token)
    {
        // Find the user by ticket
        $existingUser = User::where('ticket', $token)
            ->where('delete_flg', 0)
            ->first();

        // Check if the user exists
        if ($existingUser) {
            return view('auth.reset-password', ['title' => 'TradersUnited - Reset Password', 'user_id' => $existingUser->id]);
        }
        
        // Handle the case where the user does not exist
        return view('auth.reset-password', ['title' => 'TradersUnited - Reset Password', 'user_id' => 0]);
    }

    /**
     * Handle an incoming new password request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $Ticket = $request->token;
        $new_password = $request->password;

        // Find the user by ticket
        $existingUser = User::where('ticket', $Ticket)
            ->where('delete_flg', 0)
            ->first();

        // Check if the user exists
        if ($existingUser) {
            // Update the user's password
            $existingUser->password = bcrypt($new_password);
            $existingUser->ticket = '';
            $existingUser->save();
            
            return 0;
        } else {
            // Handle the case where the user does not exist
            return 1;
        }
    }

}
