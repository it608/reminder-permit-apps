<?php

namespace App\Console\Commands;

use App\Models\Perizinan;
use App\Mail\PerizinanExpiryMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Console\Command;
use Carbon\Carbon;

class CheckExpiringPerizinan extends Command
{
    protected $signature = 'perizinan:check-expiry';
    protected $description = 'Cek perizinan yang akan expired dan kirim notifikasi email';

    public function handle()
    {
        $perizinans = Perizinan::where('masa_berlaku_sampai', '>', Carbon::now())
            ->where('masa_berlaku_sampai', '<=', Carbon::now()->addMonths(3))
            ->get();

        $recipients = ['it@bumipanganutama.com', 'its.bpu22@gmail.com'];

        foreach ($perizinans as $perizinan) {
           $daysLeft = ceil(Carbon::now()->diffInDays(Carbon::parse($perizinan->masa_berlaku_sampai)));
            
            // 3 BULAN (90 hari) - 1 kali notifikasi
            if ($daysLeft <= 90 && $daysLeft > 60 && !$perizinan->expiry_notified_3month) {
                $this->sendNotification($perizinan, $recipients, 'reminder', $daysLeft);
                $perizinan->expiry_notified_3month = Carbon::now();
                $perizinan->save();
                $this->info("Notifikasi 3 bulan dikirim untuk: {$perizinan->no_perizinan}");
            }
            
            // 2 BULAN (60 hari) - setiap 2 minggu (14 hari)
            if ($daysLeft <= 60 && $daysLeft > 30) {
                $lastNotif = $perizinan->expiry_notified_2month_last;
                if (!$lastNotif || Carbon::parse($lastNotif)->addDays(14) <= Carbon::now()) {
                    $this->sendNotification($perizinan, $recipients, 'reminder', $daysLeft);
                    $perizinan->expiry_notified_2month_last = Carbon::now();
                    $perizinan->save();
                    $this->info("Notifikasi 2 bulan dikirim untuk: {$perizinan->no_perizinan}");
                }
            }
            
            // 1 BULAN (30 hari) - 1 kali notifikasi dengan WARNING
            if ($daysLeft <= 30 && !$perizinan->expiry_notified_1month) {
                $this->sendNotification($perizinan, $recipients, 'warning', $daysLeft);
                $perizinan->expiry_notified_1month = Carbon::now();
                $perizinan->save();
                $this->info("Notifikasi WARNING 1 bulan dikirim untuk: {$perizinan->no_perizinan}");
            }
        }

        $this->info('Pengecekan perizinan selesai.');
    }

    private function sendNotification($perizinan, $recipients, $level, $daysLeft)
    {
        try {
            Mail::to($recipients)->send(new PerizinanExpiryMail($perizinan, $level, $daysLeft));
        } catch (\Exception $e) {
            \Log::error("Gagal kirim email untuk {$perizinan->no_perizinan}: " . $e->getMessage());
        }
    }
}