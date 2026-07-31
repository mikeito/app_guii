<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NonValidatedFilesEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $files;
    public function __construct(Array $files)
    {
        $this->files = $files;
        //
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.non_validated_files');
    }
}
