<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AvenantValidationEmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $inscrit;
    public $avenant;
   public function __construct($inscrit, $avenant)
   {
       $this->inscrit= $inscrit;
       $this->avenant = $avenant;
       //
   }

   /**
    * Build the message.
    *
    * @return $this
    */
   public function build()
   {
       return $this->view('emails.validation_avenant');
   }
}
