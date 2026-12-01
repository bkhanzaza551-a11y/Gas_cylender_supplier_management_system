<?php

namespace App\Mail;

use App\Models\EmployeeRegistration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EmployeeRegistrationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $employee;

    public function __construct(EmployeeRegistration $employee)
    {
        $this->employee = $employee;
    }

    public function build()
    {
        return $this->subject('Employee Registration Confirmation')
                    ->view('emails.employee_registration')
                    ->with([
                        'name' => $this->employee->first_name . ' ' . $this->employee->last_name,
                        'email' => $this->employee->email_address,
                        'sin' => $this->employee->sin_number,
                        'status' => $this->employee->employment_status,
                    ]);
    }
}