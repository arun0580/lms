<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CourseCertificateMail extends Mailable
{
    use Queueable, SerializesModels;

    public $details;
    public $certificatePath;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($details,$certificatePath)
    {
        $this->details = $details;
        $this->certificatePath = $certificatePath;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Course Certification')->view('emails.certification')->attach($this->certificatePath);
    }
}
