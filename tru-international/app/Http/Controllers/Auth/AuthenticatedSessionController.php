<?php

namespace App\Http\Controllers\Auth;

use App\Jobs\SendVerificationEmail;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

use App\Models\User;
use App\Models\userInformation;
use App\Models\user_ip_address;

use App\Http\Controllers\FormController;




class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth/login', ['title' => 'TradersUnited - Login', 'meta_description' => 'Login to TradersUnited and connect with millions of traders worldwide.']);
    }

    /**
     * Handle an incoming authentication request.
     *
     * @param  \App\Http\Requests\Auth\LoginRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    
    //  public function store(LoginRequest $request)
    //  {
    //     // Retrieve the email and password from the request
    //     $credentials = $request->only('email', 'password');
    
    //     $ticket = Str::random(20);
    //     $user = User::where('email', $credentials['email'])->first();
    
    //     if (!$user) {
    //         return 2;
    //     }
    
    //     if (Auth::attempt($credentials)) {
    
    //         // Regenerate session
    //         $request->session()->regenerate();
    //         $authenticatedUser = Auth::user();
    //         $userInformation = UserInformation::where('user_id', $authenticatedUser->id)->first();
    
    //         if (!$userInformation) {
    //             $userInformation = new UserInformation();
    //             $userInformation->user_id = $authenticatedUser->id;
    //             $userInformation->save();
    //         }
    
    //         // Send the POST request to the external API
    //         $response = Http::withHeaders([
    //             'Authorization' => 'Bearer A2uam2ZASAjQxhaMjH7ajVohDE7fWUmy',
    //             'Content-Type' => 'application/json'
    //         ])->post('https://communitrade.tradersunited.org/api/v1/headless/auth_token', [
    //             'email' => $credentials['email']
    //         ]);
    
    //         // You can handle the API response here if necessary
    //         if ($response->successful()) {
    //             // API call was successful, process the response if needed
    //             return $response;
    //         } else {
    //             return 0;
    //         }
    //     }
    
    //     return 1;

    // }

    public function store(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');
        $ticket = Str::random(20);
        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            return 2;
        }

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $authenticatedUser = Auth::user();
            $userInformation = UserInformation::firstOrCreate(
                ['user_id' => $authenticatedUser->id]
            );
            try {
                if (isset($_SERVER['HTTP_CF_CONNECTING_IP'])) {
                    $real_ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
                } else {
                    $real_ip = $request->ip();
                }

                if (strpos($real_ip, ':') !== false && isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
                    $real_ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
                }

                // Get country code
                $ip_country = $this->getCountryCode();

                $country_name = ($ip_country === 'NONE') ? 'none' : $this->getCountryName($ip_country);

                if (!empty($real_ip)) {

                    // Retrieve the existing record based on user email and IP address
                    $existingRecord = user_ip_address::where('user_email', $authenticatedUser->email)
                        ->where('user_ip', $real_ip)
                        ->first();

                    if (!$existingRecord) {
                        // Create a new record if none exists

                            user_ip_address::create([
                                'user_id' => $authenticatedUser->id,
                                'user_email' => $authenticatedUser->email,
                                'user_ip' => $real_ip,
                                'ip_country' => $country_name, // 👈 insert country code
                                'controller' => 0,
                                'created_date' => Carbon::now('UTC')->toDateTimeString(),
                                'last_login_date' => Carbon::now('UTC')->toDateTimeString(),
                                'last_visit' => Carbon::now('UTC')->toDateTimeString()
                            ]);
                        
                    } else {
                        // Update only the 'last_visit' if the record exists
                        $existingRecord->update([
                            'ip_country' => $country_name, // 👈 insert country code
                            'last_visit' => Carbon::now('UTC')->toDateTimeString()
                        ]);
                    }
                }
            } catch (\Exception $e) {
                \Log::error('Failed to fetch IP or geolocation data: ' . $e->getMessage());
            }

            $response = Http::withHeaders([
                'Authorization' => 'Bearer A2uam2ZASAjQxhaMjH7ajVohDE7fWUmy',
                'Content-Type' => 'application/json'
            ])->post('https://communitrade.tradersunited.org/api/v1/headless/auth_token', [
                'email' => $credentials['email']
            ]);

            if ($response->successful()) {
                return $response;
            } else {
                return 0;
            }
        }

        return 1;
    }

    private function getCountryCode() {
        if (!empty($_SERVER['HTTP_CF_IPCOUNTRY'])) {
            return $_SERVER['HTTP_CF_IPCOUNTRY'];
        } elseif (!empty($_SERVER['CF-IPCountry'])) {
            return $_SERVER['CF-IPCountry'];
        } else {
            return 'NONE';
        }
    }

    private function getCountryName(string $code): string
    {
        // Country Code Mapping
        $countryCodes = [
        'AF' => 'Afghanistan',
        'AX' => 'Åland Islands',
        'AL' => 'Albania',
        'DZ' => 'Algeria',
        'AS' => 'American Samoa',
        'AD' => 'Andorra',
        'AO' => 'Angola',
        'AI' => 'Anguilla',
        'AQ' => 'Antarctica',
        'AG' => 'Antigua and Barbuda',
        'AR' => 'Argentina',
        'AM' => 'Armenia',
        'AW' => 'Aruba',
        'AU' => 'Australia',
        'AT' => 'Austria',
        'AZ' => 'Azerbaijan',
        'BS' => 'Bahamas',
        'BH' => 'Bahrain',
        'BD' => 'Bangladesh',
        'BB' => 'Barbados',
        'BY' => 'Belarus',
        'BE' => 'Belgium',
        'BZ' => 'Belize',
        'BJ' => 'Benin',
        'BM' => 'Bermuda',
        'BT' => 'Bhutan',
        'BO' => 'Bolivia',
        'BQ' => 'Bonaire, Sint Eustatius and Saba',
        'BA' => 'Bosnia and Herzegovina',
        'BW' => 'Botswana',
        'BV' => 'Bouvet Island',
        'BR' => 'Brazil',
        'IO' => 'British Indian Ocean Territory',
        'BN' => 'Brunei Darussalam',
        'BG' => 'Bulgaria',
        'BF' => 'Burkina Faso',
        'BI' => 'Burundi',
        'KH' => 'Cambodia',
        'CM' => 'Cameroon',
        'CA' => 'Canada',
        'CV' => 'Cape Verde',
        'KY' => 'Cayman Islands',
        'CF' => 'Central African Republic',
        'TD' => 'Chad',
        'CL' => 'Chile',
        'CN' => 'China',
        'CX' => 'Christmas Island',
        'CC' => 'Cocos (Keeling) Islands',
        'CO' => 'Colombia',
        'KM' => 'Comoros',
        'CG' => 'Congo',
        'CD' => 'Congo, the Democratic Republic of the',
        'CK' => 'Cook Islands',
        'CR' => 'Costa Rica',
        'CI' => "Côte d'Ivoire",
        'HR' => 'Croatia',
        'CU' => 'Cuba',
        'CW' => 'Curaçao',
        'CY' => 'Cyprus',
        'CZ' => 'Czech Republic',
        'DK' => 'Denmark',
        'DJ' => 'Djibouti',
        'DM' => 'Dominica',
        'DO' => 'Dominican Republic',
        'EC' => 'Ecuador',
        'EG' => 'Egypt',
        'SV' => 'El Salvador',
        'GQ' => 'Equatorial Guinea',
        'ER' => 'Eritrea',
        'EE' => 'Estonia',
        'ET' => 'Ethiopia',
        'FK' => 'Falkland Islands (Malvinas)',
        'FO' => 'Faroe Islands',
        'FJ' => 'Fiji',
        'FI' => 'Finland',
        'FR' => 'France',
        'GF' => 'French Guiana',
        'PF' => 'French Polynesia',
        'TF' => 'French Southern Territories',
        'GA' => 'Gabon',
        'GM' => 'Gambia',
        'GE' => 'Georgia',
        'DE' => 'Germany',
        'GH' => 'Ghana',
        'GI' => 'Gibraltar',
        'GR' => 'Greece',
        'GL' => 'Greenland',
        'GD' => 'Grenada',
        'GP' => 'Guadeloupe',
        'GU' => 'Guam',
        'GT' => 'Guatemala',
        'GG' => 'Guernsey',
        'GN' => 'Guinea',
        'GW' => 'Guinea-Bissau',
        'GY' => 'Guyana',
        'HT' => 'Haiti',
        'HM' => 'Heard Island and McDonald Islands',
        'VA' => 'Holy See (Vatican City State)',
        'HN' => 'Honduras',
        'HK' => 'Hong Kong',
        'HU' => 'Hungary',
        'IS' => 'Iceland',
        'IN' => 'India',
        'ID' => 'Indonesia',
        'IR' => 'Iran, Islamic Republic of',
        'IQ' => 'Iraq',
        'IE' => 'Ireland',
        'IM' => 'Isle of Man',
        'IL' => 'Israel',
        'IT' => 'Italy',
        'JM' => 'Jamaica',
        'JP' => 'Japan',
        'JE' => 'Jersey',
        'JO' => 'Jordan',
        'KZ' => 'Kazakhstan',
        'KE' => 'Kenya',
        'KI' => 'Kiribati',
        'KP' => "Korea, Democratic People's Republic of",
        'KR' => 'Korea, Republic of',
        'KW' => 'Kuwait',
        'KG' => 'Kyrgyzstan',
        'LA' => "Lao People's Democratic Republic",
        'LV' => 'Latvia',
        'LB' => 'Lebanon',
        'LS' => 'Lesotho',
        'LR' => 'Liberia',
        'LY' => 'Libya',
        'LI' => 'Liechtenstein',
        'LT' => 'Lithuania',
        'LU' => 'Luxembourg',
        'MO' => 'Macao',
        'MK' => 'North Macedonia',
        'MG' => 'Madagascar',
        'MW' => 'Malawi',
        'MY' => 'Malaysia',
        'MV' => 'Maldives',
        'ML' => 'Mali',
        'MT' => 'Malta',
        'MH' => 'Marshall Islands',
        'MQ' => 'Martinique',
        'MR' => 'Mauritania',
        'MU' => 'Mauritius',
        'YT' => 'Mayotte',
        'MX' => 'Mexico',
        'FM' => 'Micronesia, Federated States of',
        'MD' => 'Moldova, Republic of',
        'MC' => 'Monaco',
        'MN' => 'Mongolia',
        'ME' => 'Montenegro',
        'MS' => 'Montserrat',
        'MA' => 'Morocco',
        'MZ' => 'Mozambique',
        'MM' => 'Myanmar',
        'NA' => 'Namibia',
        'NR' => 'Nauru',
        'NP' => 'Nepal',
        'NL' => 'Netherlands',
        'NC' => 'New Caledonia',
        'NZ' => 'New Zealand',
        'NI' => 'Nicaragua',
        'NE' => 'Niger',
        'NG' => 'Nigeria',
        'NU' => 'Niue',
        'NF' => 'Norfolk Island',
        'MP' => 'Northern Mariana Islands',
        'NO' => 'Norway',
        'OM' => 'Oman',
        'PK' => 'Pakistan',
        'PW' => 'Palau',
        'PS' => 'Palestine, State of',
        'PA' => 'Panama',
        'PG' => 'Papua New Guinea',
        'PY' => 'Paraguay',
        'PE' => 'Peru',
        'PH' => 'Philippines',
        'PN' => 'Pitcairn',
        'PL' => 'Poland',
        'PT' => 'Portugal',
        'PR' => 'Puerto Rico',
        'QA' => 'Qatar',
        'RE' => 'Réunion',
        'RO' => 'Romania',
        'RU' => 'Russian Federation',
        'RW' => 'Rwanda',
        'BL' => 'Saint Barthélemy',
        'SH' => 'Saint Helena, Ascension and Tristan da Cunha',
        'KN' => 'Saint Kitts and Nevis',
        'LC' => 'Saint Lucia',
        'MF' => 'Saint Martin (French part)',
        'PM' => 'Saint Pierre and Miquelon',
        'VC' => 'Saint Vincent and the Grenadines',
        'WS' => 'Samoa',
        'SM' => 'San Marino',
        'ST' => 'Sao Tome and Principe',
        'SA' => 'Saudi Arabia',
        'SN' => 'Senegal',
        'RS' => 'Serbia',
        'SC' => 'Seychelles',
        'SL' => 'Sierra Leone',
        'SG' => 'Singapore',
        'SX' => 'Sint Maarten (Dutch part)',
        'SK' => 'Slovakia',
        'SI' => 'Slovenia',
        'SB' => 'Solomon Islands',
        'SO' => 'Somalia',
        'ZA' => 'South Africa',
        'GS' => 'South Georgia and the South Sandwich Islands',
        'SS' => 'South Sudan',
        'ES' => 'Spain',
        'LK' => 'Sri Lanka',
        'SD' => 'Sudan',
        'SR' => 'Suriname',
        'SJ' => 'Svalbard and Jan Mayen',
        'SE' => 'Sweden',
        'CH' => 'Switzerland',
        'SY' => 'Syrian Arab Republic',
        'TW' => 'Taiwan, Province of China',
        'TJ' => 'Tajikistan',
        'TZ' => 'Tanzania, United Republic of',
        'TH' => 'Thailand',
        'TL' => 'Timor-Leste',
        'TG' => 'Togo',
        'TK' => 'Tokelau',
        'TO' => 'Tonga',
        'TT' => 'Trinidad and Tobago',
        'TN' => 'Tunisia',
        'TR' => 'Turkey',
        'TM' => 'Turkmenistan',
        'TC' => 'Turks and Caicos Islands',
        'TV' => 'Tuvalu',
        'UG' => 'Uganda',
        'UA' => 'Ukraine',
        'AE' => 'United Arab Emirates',
        'GB' => 'United Kingdom',
        'US' => 'United States',
        'UM' => 'United States Minor Outlying Islands',
        'UY' => 'Uruguay',
        'UZ' => 'Uzbekistan',
        'VU' => 'Vanuatu',
        'VE' => 'Venezuela, Bolivarian Republic of',
        'VN' => 'Viet Nam',
        'VG' => 'Virgin Islands, British',
        'VI' => 'Virgin Islands, U.S.',
        'WF' => 'Wallis and Futuna',
        'EH' => 'Western Sahara',
        'YE' => 'Yemen',
        'ZM' => 'Zambia',
        'ZW' => 'Zimbabwe',
        // Cloudflare Special Codes
        'T1' => 'Tor Network',
        'XX' => 'Unknown'
        ];
        
        $code = strtoupper(trim($code));
        return $countryCodes[$code] ?? 'Unknown';
    }

    
   



    
    // Check if the user's email is verified
    // if (!$user->email_verified) {
    //     $existingUserInformation = UserInformation::where('user_id', $user->id)->first();

    //     $user->update(['ticket' => $ticket]);
    //     SendVerificationEmail::dispatch($request->email, $ticket, $existingUserInformation->first_name);
    //     return 3;
    // }
     

    /**
     * Destroy an authenticated session.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // Redirect to the main page
        return redirect('/login'); // Change '/' to your main page URL if different
    }
}
