<?php
// app/Mail/DemandePretNotification.php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\User;
use App\Models\finance\Pret; 

class DemandePretNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $pret;

    public function __construct(User $user, Pret $pret)
    {
        $this->user = $user;
        $this->pret = $pret;
    }

    public function build()
    {
        return $this->subject('Nouvelle demande de prêt - ' . config('app.name'))
                    ->markdown('emails.demande_pret') // Utilisation de Markdown
                    ->with([
                        'user' => $this->user,
                        'pret' => $this->pret
                    ]);
    }
}