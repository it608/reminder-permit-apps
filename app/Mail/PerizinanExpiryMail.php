<?php

namespace App\Mail;

use App\Models\Perizinan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;

class PerizinanExpiryMail extends Mailable
{
    use Queueable, SerializesModels;

    public $perizinan;
    public $warningLevel;
    public $daysLeft;
    public $daysLeftRounded;
    public $formattedDate;

    public function __construct(Perizinan $perizinan, $warningLevel, $daysLeft)
    {
        $this->perizinan = $perizinan;
        $this->warningLevel = $warningLevel;
        $this->daysLeft = $daysLeft;
        $this->daysLeftRounded = ceil($daysLeft); // Pembulatan ke atas
        $this->formattedDate = Carbon::parse($perizinan->masa_berlaku_sampai)->format('d F Y');
    }

    public function build()
    {
        $subject = $this->warningLevel === 'warning' 
            ? '⚠️ [PERINGATAN] Perizinan Akan Berakhir dalam ' . $this->daysLeftRounded . ' Hari! ⚠️'
            : '📅 Pengingat: Perizinan Akan Berakhir';

        return $this->from(config('mail.from.address'), config('mail.from.name'))
                    ->subject($subject . ' - ' . $this->perizinan->no_perizinan)
                    ->view('emails.perizinan_expiry');
    }
}