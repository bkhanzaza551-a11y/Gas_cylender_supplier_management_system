<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserCreatedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $password;
    public $companyName;
    public $roleName;

    public function __construct($user, $password, $companyName = null, $roleName = null)
    {
        $this->user = $user;
        $this->password = $password;
        $this->companyName = $companyName ?? ($user->company->name ?? 'Gas & Cylinder ERP');
        $this->roleName = $roleName ?? ucwords(str_replace('_', ' ', $user->role));
    }

    public function build()
    {
        return $this->subject("Your Account Credentials - {$this->companyName}")
                    ->view('emails.user_created')
                    ->with([
                        'name' => $this->user->name,
                        'email' => $this->user->email,
                        'password' => $this->password,
                        'companyName' => $this->companyName,
                        'roleName' => $this->roleName,
                        'loginUrl' => url('/login')
                    ]);
    }
}