<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ClaimRequestConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $claimData;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($claimData)
    {
        $this->claimData = $claimData;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Company Claim Request Received')
                    ->view('emails.claim_request_confirmation')
                    ->with(['claimData' => $this->claimData]);
    }
}
