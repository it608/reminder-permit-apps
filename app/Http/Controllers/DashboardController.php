<?php

namespace App\Http\Controllers;

use App\Models\Perizinan;
use App\Models\Perjanjian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Statistik Perizinan
        $totalPerizinan = Perizinan::count();
        $expiringPerizinan = Perizinan::where('masa_berlaku_sampai', '<=', now()->addDays(30))
            ->where('masa_berlaku_sampai', '>=', now())->count();
        $expiredPerizinan = Perizinan::where('masa_berlaku_sampai', '<', now())->count();
        
        // Statistik Perjanjian
        $totalPerjanjian = Perjanjian::count();
        $expiringPerjanjian = Perjanjian::where('deadline_perpanjangan', '<=', now()->addDays(30))
            ->where('deadline_perpanjangan', '>=', now())->count();
        $expiredPerjanjian = Perjanjian::where('deadline_perpanjangan', '<', now())->count();
        
        // Total Reminder untuk stat card ke-3
        $totalReminder = $expiringPerizinan + $expiredPerizinan + $expiringPerjanjian + $expiredPerjanjian;
        
        // Helper function untuk days left
        // function getDaysLeft($date) {
            // return now()->diffInDays(\Carbon\Carbon::parse($date), false);
        // }

        function getDaysLeft($date) {
            return floor(now()->diffInDays(\Carbon\Carbon::parse($date), false));
        }
        
        
        // Kumpulkan semua reminder items (hanya yang ≤90 hari)
        $urgentItems = [];   // ≤30 hari
        $warningItems = [];  // 31-60 hari
        $infoItems = [];     // 61-90 hari
        
        // Perizinan
        $perizinans = Perizinan::all();
        foreach ($perizinans as $item) {
            $daysLeft = getDaysLeft($item->masa_berlaku_sampai);
            if ($daysLeft < 0 || $daysLeft > 90) continue;
            
            $reminder = [
                'id' => $item->id,
                'type' => 'perizinan',
                'title' => $item->no_perizinan,
                'subtitle' => $item->perusahaan,
                'days_left' => $daysLeft,
            ];
            
            if ($daysLeft <= 30) {
                $urgentItems[] = $reminder;
            } elseif ($daysLeft <= 60) {
                $warningItems[] = $reminder;
            } else {
                $infoItems[] = $reminder;
            }
        }
        
        // Perjanjian
        $perjanjians = Perjanjian::all();
        foreach ($perjanjians as $item) {
            $daysLeft = getDaysLeft($item->deadline_perpanjangan);
            if ($daysLeft < 0 || $daysLeft > 90) continue;
            
            $reminder = [
                'id' => $item->id,
                'type' => 'perjanjian',
                'title' => $item->obyek_perjanjian,
                'subtitle' => $item->pihak_pertama . ' - ' . $item->pihak_kedua,
                'days_left' => $daysLeft,
            ];
            
            if ($daysLeft <= 30) {
                $urgentItems[] = $reminder;
            } elseif ($daysLeft <= 60) {
                $warningItems[] = $reminder;
            } else {
                $infoItems[] = $reminder;
            }
        }
        
        // Urutkan berdasarkan days left terdekat
        usort($urgentItems, fn($a, $b) => $a['days_left'] - $b['days_left']);
        usort($warningItems, fn($a, $b) => $a['days_left'] - $b['days_left']);
        usort($infoItems, fn($a, $b) => $a['days_left'] - $b['days_left']);
        
        $totalUrgent = count($urgentItems);
        $totalWarning = count($warningItems);
        $totalInfo = count($infoItems);
        $totalReminderKanban = $totalUrgent + $totalWarning + $totalInfo;
        
        return view('dashboard', compact(
            'totalPerizinan',
            'totalPerjanjian',
            'expiringPerizinan',
            'expiredPerizinan',
            'expiringPerjanjian',
            'expiredPerjanjian',
            'totalReminder',
            'urgentItems',
            'warningItems',
            'infoItems',
            'totalUrgent',
            'totalWarning',
            'totalInfo',
            'totalReminderKanban'
        ));
    }
}