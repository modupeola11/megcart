<?php

namespace App\Mail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VerifyEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $url;

    public function __construct($user, $url)
    {
        $this->user = $user;
        $this->url = $url;
    }

    public function build(): VerifyEmail
    {
        return $this->subject('Verify Your Email')
                    ->view('emails.verify-email')
                    ->with([
                        'name' => $this->user,
                        'url' => $this->url,
                    ]);
    }
}


?>