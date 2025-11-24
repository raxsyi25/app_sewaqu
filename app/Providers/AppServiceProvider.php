<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Transaction;
use App\Models\Report;
use App\Models\Question;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // === 🔔 Transaksi ===
        $notifTransaksi = Transaction::where('status', 'pending')->count();
        $notifPengembalian = Transaction::where('status', 'menunggu_pengembalian')->count();

        // === 📣 Laporan ===
        $notifReport = Report::where('status', 'Menunggu Balasan Admin')->count();

        // === ❓ Pertanyaan ===
        $notifQuestion = Question::where('status', 'Belum Dibalas')->count();

        // === 🧮 Total semua notif ===
        $notifCount = $notifTransaksi + $notifPengembalian + $notifReport + $notifQuestion;

        // === 📤 Bagikan ke semua view ===
        View::share('notifCount', $notifCount);

        // === 📜 Ambil 10 notifikasi terakhir ===
        $notifs = collect()
            // Transaksi
            ->merge(
                Transaction::whereIn('status', ['pending', 'menunggu_pengembalian'])
                    ->select('id', 'nama', 'status', 'created_at')
                    ->get()
                    ->map(fn($t) => [
                        'tipe' => 'Transaksi',
                        'judul' => $t->status == 'pending' ? "Transaksi baru dari {$t->nama}" : "Pengembalian dari {$t->nama}",
                        'status' => $t->status,
                        'waktu' => $t->created_at,
                    ])
            )
            // Laporan
            ->merge(
                Report::whereIn('status', ['Menunggu Balasan Admin',])
                    ->select('id', 'subject', 'status', 'created_at')
                    ->get()
                    ->map(fn($r) => [
                        'tipe' => 'Laporan',
                        'judul' => "Laporan: {$r->subject}",
                        'status' => $r->status,
                        'waktu' => $r->created_at,
                    ])
            )
            // Pertanyaan
            ->merge(
                Question::whereIn('status', ['Belum Dibalas',])
                    ->select('id', 'subject', 'status', 'created_at')
                    ->get()
                    ->map(fn($q) => [
                        'tipe' => 'Pertanyaan',
                        'judul' => "Pertanyaan: {$q->subject}",
                        'status' => $q->status,
                        'waktu' => $q->created_at,
                    ])
            )
            ->sortByDesc('waktu')
            ->take(10);

        View::share('notifs', $notifs);
    }
}
