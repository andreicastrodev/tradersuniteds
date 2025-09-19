<?php

namespace App\Jobs;

use Mail;
use App\Mail\EmailVerification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendVerificationEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $email;
    protected $ticket;
    protected $first_name;

    public function __construct($email, $ticket, $first_name)
    {
        $this->email = $email;
        $this->ticket = $ticket;
        $this->first_name = $first_name;
    }

    public function handle()
    {
        Mail::to($this->email)->send(new EmailVerification([
            'email' => $this->email,
            'token' => $this->ticket,
            'first_name' => $this->first_name
        ]));
    }
}
