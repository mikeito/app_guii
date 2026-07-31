<?php

namespace App\Mail;

use App\Models\Inscrit;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InscritCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $inscrit;
    public $user;
    public $password;

    public function __construct(Inscrit $inscrit, User $user, String $password)
    {
        $this->inscrit = $inscrit;
        $this->user = $user;
        $this->password = $password;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.inscrit_created');
    }
}
