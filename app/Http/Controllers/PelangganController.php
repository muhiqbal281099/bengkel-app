<?php

namespace App\Http\Controllers;

use App\Models\BengkelSetting;
use App\Models\Queue;
use App\Models\QueueService;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelangganController extends Controller
{
    /**
     * Dashboard / Beranda Pelanggan:
     * - Identitas Pelanggan & Identitas Kendaraan
     * - Rangkuman Status (Servis Berjalan vs Riwayat Selesai)
     * - Live Progress Servis Berjalan (Hanya antrean yang sedang aktif)
     * - Notifikasi Rekomendasi Montir
     */
    public function dashboard(): View
    {
        $pelanggan = auth()->user();

        // Daftar kendaraan milik pelanggan ini
        $kendaraans = $pelanggan->kendaraans()->orderBy('no_polisi')->get();
        $kendaraanIds = $kendaraans->pluck('id');

        // Antrean yang sedang berjalan (termasuk yang ditandai selesai oleh montir tetapi BELUM bayar di kasir)
        // Setelah pembayaran selesai (ada transaksi), antrean baru dianggap benar-benar selesai
        $activeQueues = Queue::with(['kendaraan', 'service', 'queueServices.service', 'montor', 'transaction'])
            ->whereIn('kendaraan_id', $kendaraanIds)
            ->whereDoesntHave('transaction')
            ->where('status', '!=', 'cancelled')
            ->latest('id')
            ->get();

        // Total riwayat servis yang telah benar-benar selesai (sudah lunas di kasir) atau dibatalkan
        $completedCount = Queue::whereIn('kendaraan_id', $kendaraanIds)
            ->where(function ($q) {
                $q->whereHas('transaction')
                    ->orWhere('status', 'cancelled');
            })
            ->count();

        // Rekomendasi servis tambahan dari montir yang membutuhkan konfirmasi pelanggan
        $pendingServices = QueueService::with(['queue.kendaraan', 'queue.montor', 'service'])
            ->whereIn('queue_id', $activeQueues->pluck('id'))
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('pelanggan.dashboard', compact(
            'pelanggan',
            'kendaraans',
            'activeQueues',
            'completedCount',
            'pendingServices'
        ));
    }

    /**
     * Menu Khusus "Servis Berjalan":
     * Memantau pengerjaan sepeda motor yang SEDANG AKTIF dikerjakan montir secara live.
     */
    public function activeServices(): View
    {
        $pelanggan = auth()->user();
        $kendaraanIds = $pelanggan->kendaraans()->pluck('id');

        // Antrean yang sedang berjalan (termasuk yang ditandai selesai oleh montir tetapi BELUM bayar di kasir)
        $activeQueues = Queue::with(['kendaraan', 'service', 'queueServices.service', 'montor', 'transaction'])
            ->whereIn('kendaraan_id', $kendaraanIds)
            ->whereDoesntHave('transaction')
            ->where('status', '!=', 'cancelled')
            ->latest('id')
            ->get();

        // Rekomendasi servis yang membutuhkan konfirmasi
        $pendingServices = QueueService::with(['queue.kendaraan', 'queue.montor', 'service'])
            ->whereIn('queue_id', $activeQueues->pluck('id'))
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('pelanggan.active', compact(
            'pelanggan',
            'activeQueues',
            'pendingServices'
        ));
    }

    /**
     * Menu Khusus "Riwayat Servis" Pelanggan:
     * Menyimpan dan menampilkan seluruh riwayat servis yang telah benar-benar selesai (lunas di kasir) atau dibatalkan.
     */
    public function history(): View
    {
        $pelanggan = auth()->user();
        $kendaraanIds = $pelanggan->kendaraans()->pluck('id');

        $historyQueues = Queue::with([
            'kendaraan',
            'service',
            'queueServices.service',
            'montor',
            'transaction.details.sparepart',
            'transaction.kasir',
        ])
            ->whereIn('kendaraan_id', $kendaraanIds)
            ->where(function ($q) {
                $q->whereHas('transaction')
                    ->orWhere('status', 'cancelled');
            })
            ->latest('updated_at')
            ->paginate(10);

        return view('pelanggan.history', compact('pelanggan', 'historyQueues'));
    }

    /**
     * Melihat / Mencetak Nota Pembayaran dari Riwayat Servis Pelanggan.
     */
    public function receipt(Transaction $transaction): View
    {
        $transaction->load([
            'queue.kendaraan.user',
            'queue.service',
            'queue.queueServices.service',
            'queue.montor',
            'details.sparepart',
            'kasir',
        ]);

        // Verifikasi kepemilikan nota oleh pelanggan yang login
        if ((int) ($transaction->queue?->kendaraan?->user_id ?? 0) !== (int) auth()->id()) {
            abort(403, 'Anda tidak memiliki hak akses terhadap nota pembayaran ini.');
        }

        $setting = BengkelSetting::getSettings();

        return view('kasir.receipt', compact('transaction', 'setting'));
    }

    /**
     * Menu Konfirmasi Pelanggan: Terima atau Tolak Rekomendasi Servis Tambahan dari Montir.
     */
    public function confirmService(Request $request, QueueService $queueService): RedirectResponse
    {
        $queueService->load('queue.kendaraan', 'service');

        // Pastikan kendaraan pada antrean ini benar milik pelanggan yang sedang login
        if ((int) $queueService->queue->kendaraan->user_id !== (int) auth()->id()) {
            abort(403, 'Anda tidak memiliki hak akses terhadap antrean ini.');
        }

        $validated = $request->validate([
            'decision' => ['required', 'in:accept,reject'],
        ]);

        $namaLayanan = $queueService->service->nama_layanan ?? 'Layanan Servis';

        if ($validated['decision'] === 'accept') {
            $queueService->update([
                'status' => 'confirmed',
            ]);

            return back()->with('success', "Anda MENYETUJUI rekomendasi penambahan '{$namaLayanan}'. Montir akan segera memproses layanan ini.");
        }

        $queueService->update([
            'status' => 'rejected',
        ]);

        return back()->with('info', "Anda MENOLAK rekomendasi penambahan '{$namaLayanan}'. Layanan ini tidak akan dimasukkan ke tagihan servis.");
    }
}
