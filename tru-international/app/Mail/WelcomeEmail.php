<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WelcomeEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $formData;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($formData)
    {
        $this->formData = $formData;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $firstName = $this->formData['first_name'];
        $subject = "Welcome, {$firstName}! Ready for the TRU Experience?🚀";
        $preheader = "Start to connect, interact, learn, and succeed together with traders worldwide!";

        return $this->subject($subject)
                    ->view('emails.email_welcome')
                    ->with([
                        'formData' => $this->formData,
                        'preheader' => $preheader
                    ]);
    }
}
