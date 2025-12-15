<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserCreated extends Mailable
{
    use Queueable, SerializesModels;

    public $username;
    public $email;
    public $plainPassword;

    public function __construct($username, $email, $plainPassword)
    {
        $this->username = $username;
        $this->email = $email;
        $this->plainPassword = $plainPassword;
    }

    public function build()
    {
        return $this->subject('Your New Account Info')
                    ->view('emails.user_created');
    }
}
