<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use App\Jobs\SendVerificationEmail;

use App\Models\User;
use App\Models\userInformation;
use App\Models\landing_page_subscribers;

use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

use App\Http\Controllers\FormController;


use Egulias\EmailValidator\EmailValidator;
use Egulias\EmailValidator\Validation\RFCValidation;
use WillDurand\Email\DomainBlacklist\Validator\BlacklistValidator; // Ensure correct namespace


class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {   
        return view('auth/register', ['title' => 'TradersUnited - Registration', 'meta_description' => 'Sign up to TradersUnited and enjoy unparallel trading resources, benefits, and support. Registration only takes a minute!']);
    }

    /**
     * Handle an incoming registration request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */

    // public function verifyUser(Request $request)
    // {
    //     $request->validate([
    //         'email' => ['required', 'string', 'email', 'max:255']
    //     ]);
    
    //     $ticket = Str::random(20);
    //     $existingUser = User::where('email', $request->email)->first();
    
    //     if ($existingUser) {
    //         if ($existingUser->email_verified == 0) {
    //             $existingUser->update(['ticket' => $ticket]);
    //             $formController = new FormController();
    //             $response = $formController->EmailVerification($request->email, $ticket);
    //             return 1;
    //         } else {
    //             return 2;
    //         }
    //     }
    //     return 0;
    // } 

    // public function verifyUser(Request $request)
    // {
    //     $request->validate([
    //         'email' => ['required', 'string', 'email', 'max:255']
    //     ]);

    //     $email = $request->email;

    //     // Validate email syntax using egulias/email-validator
    //     $validator = new EmailValidator();
    //     if (!$validator->isValid($email, new RFCValidation())) {
    //         return response()->json(['error' => 'Invalid email address.'], 400);
    //     }

    //     // Check if the email domain is in the disposable email list
    //     $domain = substr(strrchr($email, "@"), 1);
    //     $disposableDomains = json_decode(Storage::get('disposable_domains.json'), true);

    //     if (in_array($domain, $disposableDomains)) {
    //         return response()->json(['error' => 'Disposable email addresses are not allowed.'], 400);
    //     }

    //     $ticket = Str::random(20);
    //     $existingUser = User::where('email', $email)->first();

    //     if ($existingUser) {
    //         if ($existingUser->email_verified == 0) {
    //             $existingUser->update(['ticket' => $ticket]);
    //             $formController = new FormController();
    //             $response = $formController->EmailVerification($email, $ticket);

    //             // Here you can handle the response based on your business logic
    //             return response()->json(['status' => 1, 'message' => 'Email verification pending.']);
    //         } else {
    //             return response()->json(['status' => 2, 'message' => 'User already registered.']);
    //         }
    //     }

    //     return response()->json(['status' => 0, 'message' => 'User not found.']);
    // }

    // public function verifyUser(Request $request)
    // {
    //     $request->validate([
    //         'email' => ['required', 'string', 'email', 'max:255']
    //     ]);

    //     $email = $request->email;

    //     // Validate email syntax using egulias/email-validator
    //     $validator = new EmailValidator();
    //     if (!$validator->isValid($email, new RFCValidation())) {
    //         return response()->json(['error' => 'Invalid email address.'], 400);
    //     }

    //     // Check if the email domain is in the disposable email list
    //     $domain = substr(strrchr($email, "@"), 1);

    //     // Fetch the disposable email domains list from the remote JSON file
    //     $response = Http::get('https://raw.githubusercontent.com/ivolo/disposable-email-domains/master/index.json');
    //     $disposableDomains = $response->json();

    //     if (in_array($domain, $disposableDomains)) {
    //         return 3;
    //     }

    //     $ticket = Str::random(20);
        
    //     $existingUser = User::where('email', $email)->first();

    //     if ($existingUser) {
    //         $existingUserInformation = UserInformation::where('user_id', $existingUser->id)->first();

    //         if ($existingUser->email_verified == 0) {
    //             $existingUser->update(['ticket' => $ticket]);
    //             $formController = new FormController();
    //             $response = $formController->EmailVerification($email, $ticket, $existingUserInformation->first_name);

    //             // Here you can handle the response based on your business logic
    //             return 1;
    //         } else {
    //             return 2;
    //         }
    //     }

    //     return 0;
    // }

    public function verifyUser(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'email', 'max:255']
        ]);

        $email = $request->email;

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
            return 3;
        }

        $ticket = Str::random(20);

        $existingUser = User::where('email', $email)->first();

        if ($existingUser) {
            $existingUserInformation = UserInformation::where('user_id', $existingUser->id)->first();

            if ($existingUser->email_verified == 0) {
                $existingUser->update(['ticket' => $ticket]);

                // Dispatch the email verification job
                SendVerificationEmail::dispatch($email, $ticket, $existingUserInformation->first_name);

                return 1;
            } else {
                return 2;
            }
        }

        return 0;
    }

    // public function saveEmail(Request $request)
    // {
    //     $request->validate([
    //         'email' => ['required', 'string', 'email', 'max:255']
    //     ]);

    //     $email = $request->email;

    //     // Validate email syntax using egulias/email-validator
    //     $validator = new EmailValidator();
    //     if (!$validator->isValid($email, new RFCValidation())) {
    //         return response()->json(['error' => 'Invalid email address.'], 400);
    //     }

    //     // Check if the email domain is in the disposable email list
    //     $domain = substr(strrchr($email, "@"), 1);

    //     // Fetch the disposable email domains list from the remote JSON file
    //     $response = Http::get('https://raw.githubusercontent.com/ivolo/disposable-email-domains/master/index.json');
    //     $disposableDomains = $response->json();

    //     if (in_array($domain, $disposableDomains)) {
    //         return 3;
    //     }

    //     $ticket = Str::random(20);
        
    //     $existingUser = User::where('email', $email)->first();

    //     if ($existingUser) {
    //         $existingUserInformation = UserInformation::where('user_id', $existingUser->id)->first();

    //         if ($existingUser->email_verified == 0) {
    //             $existingUser->update(['ticket' => $ticket]);
    //             $formController = new FormController();
    //             $response = $formController->EmailVerification($email, $ticket, $existingUserInformation->first_name);

    //             // Here you can handle the response based on your business logic
    //             return 1;
    //         } else {
    //             return 2;
    //         }
    //     }

    //     // Check if the email already exists in the landing_page_subscribers table
    //     $existingSubscriber = landing_page_subscribers::where('email', $email)->first();

    //     if ($existingSubscriber) {
    //         // Update the created_date if the email exists
    //         $existingSubscriber->update([
    //             'created_date' => Carbon::now()->setTimezone('GMT')
    //         ]);
    //     } else {
    //         // Save the email to the landing_page_subscribers table with the created_date as GMT+0
    //         landing_page_subscribers::create([
    //             'email' => $email,
    //             'created_date' => Carbon::now()->setTimezone('GMT')
    //         ]);
    //     }

    //     return 0;
    // }

    public function saveEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email:rfc,dns']
        ]);

        $email = $request->email;

        // Validate email syntax using egulias/email-validator
        $validator = new EmailValidator();
        if (!$validator->isValid($email, new RFCValidation())) {
            return response()->json(['error' => 'Invalid email address.'], 400);
        }

        // Cache the disposable email domains list
        $disposableDomains = Cache::remember('disposable_email_domains', 3600, function () {
            return Http::get('https://raw.githubusercontent.com/ivolo/disposable-email-domains/master/index.json')->json();
        });

        $domain = substr(strrchr($email, "@"), 1);
        if (in_array($domain, $disposableDomains)) {
            return 3;
        }

        $ticket = Str::random(20);
        
        $user = User::with('userInformation')->where('email', $email)->first();

        if ($user) {
           
            return 2;

        }

        // Check if the email already exists in the landing_page_subscribers table
        $subscriber = landing_page_subscribers::updateOrCreate(
            ['email' => $email],
            ['created_date' => Carbon::now()->setTimezone('GMT')]
        );

        return 0;
    }


    

    public function store(Request $request)
    {
        Log::info('Registration store method called', ['email' => $request->email]);
        
        $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
            'first_name' => ['required', 'string', 'max:255'], // Add validation for the name field
            'last_name' => ['required', 'string', 'max:255']
        ]);
    
        $ticket = Str::random(20);
        // $zoho_id = $this->generateUniqueZohoId();
    
        $existingUser = User::where('email', $request->email)->first();
    
        if ($existingUser) {
            Log::info('Existing user found, skipping API call', ['email' => $request->email]);
            $existingUserInformation = UserInformation::where('user_id', $existingUser->id)->first();

            if ($existingUser->email_verified == 0) {
                $existingUser->update(['ticket' => $ticket]);
                SendVerificationEmail::dispatch($request->email, $ticket, $existingUserInformation->first_name);

                return 1;
            } else {
                return 2;
            }
        }
    
        Log::info('Creating new user', ['email' => $request->email]);
        // Create the user
        $user = User::create([
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'email_verified' => 0,
            'ticket' => $ticket,
            'ad_subchannel' => 0,
            'tracking_link' => 0,
            'user_flg' => 0,
            'block_flg' => 0,
            'delete_flg' => 0,
            'created_user' => 0,
            'updated_user' => 0,
            'membership_type' => 1,
            'created_date' => Carbon::now(),
            'updated_date' => Carbon::now()
        ]);
    
        // Create the associated user information
        $userInfo = UserInformation::create([
            'user_id' => $user->id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'displayed_name' => $request->first_name . ' ' . $request->last_name,
            'verification_status' => 0,
        ]);


        SendVerificationEmail::dispatch($request->email, $ticket, $request->first_name);
    
        Log::info('About to call activatePendingUsers', ['email' => $request->email]);
        // Activate pending users on the firm server
        $this->activatePendingUsers($request->email);
        Log::info('After activatePendingUsers call', ['email' => $request->email]);
    
        return 0;
    }
    
    // private function generateUniqueZohoId()
    // {
    //     $zoho_id = Str::random(6);
    
    //     // Check if the generated zoho_id already exists
    //     while (User::where('zoho_id', $zoho_id)->exists()) {
    //         $zoho_id = Str::random(6); // Regenerate the zoho_id
    //     }
    
    //     return $zoho_id;
    // }

    /**
     * Activate pending users on the firm server after successful registration
     *
     * @param string $email
     * @return void
     */
    private function activatePendingUsers($email)
    {
        $firmServerUrl = 'http://192.168.202.72:1000/api/activate-pending-users';

        Log::info('Attempting to activate pending users', [
            'email' => $email,
            'url' => $firmServerUrl
        ]);

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ])->timeout(10)->post($firmServerUrl, [
                'email' => $email
            ]);

            $httpCode = $response->status();
            
            Log::info('API response received', [
                'email' => $email,
                'http_code' => $httpCode,
                'response_body' => $response->body()
            ]);

            if ($httpCode === 200) {
                Log::info('Pending users activated successfully', [
                    'email' => $email,
                    'response' => $response->json()
                ]);
            } else {
                Log::warning('Failed to activate pending users', [
                    'email' => $email,
                    'http_code' => $httpCode,
                    'response' => $response->json()
                ]);
            }
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('Connection error activating pending users', [
                'email' => $email,
                'error' => $e->getMessage(),
                'url' => $firmServerUrl
            ]);
        } catch (\Exception $e) {
            Log::error('Error activating pending users', [
                'email' => $email,
                'error' => $e->getMessage(),
                'error_class' => get_class($e),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
    
}
