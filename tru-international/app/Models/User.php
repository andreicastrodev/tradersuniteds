<?php 

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

use App\Models\userInformation;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'email',
        'password',
        'Profile_skip',
        'survey_category',
        'zoho_account_id',
        'email_verified',
        'survey_category',
        'ticket',
        'membership_type',
        'ad_subchannel',
        'tracking_link',
        'user_flg',
        'block_flg',
        'delete_flg',
        'created_date',
        'created_user',
        'updated_date',
        'updated_user',
        'Loggin_start',
        'lead_source',
        'membership_created',
        'membership_end',
        'CommuniTrade_ID',
        'CommuniTrade_Name',
        'CommuniTrade_Email',
        'CommuniTrade_Profile',
        'communiTrade_activity_score',
        'communiTrade_connection',
        'communiTrade_contribution',
        'communiTrade_participation',
        'updated_controller',
        'referred_by',
        'zoho_contact_id',
        'identification_file_controller',  // Add this field
        'identification_file',              // Add this field
        'no_attempt',
        'stripe_customer_id'                // Add this field
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Get the associated user information for the user.
     */
    public function userInformation()
    {
        return $this->hasOne(userInformation::class, 'user_id');
    }
}