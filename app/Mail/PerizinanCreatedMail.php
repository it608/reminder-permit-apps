<?php

namespace App\Mail;

use App\Models\Perizinan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PerizinanCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $perizinan;
    public $lampiranCount;

    public function __construct(Perizinan $perizinan, $lampiranCount)
    {
        $this->perizinan = $perizinan;
        $this->lampiranCount = $lampiranCount;
    }

    public function build()
    {
        return $this->from(config('mail.from.address'), config('mail.from.name'))
                    ->subject('[Notifikasi] Perizinan Baru Ditambahkan - ' . $this->perizinan->no_perizinan)
                    ->view('emails.perizinan_created');
    }
}