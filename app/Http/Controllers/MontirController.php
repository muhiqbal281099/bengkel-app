<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\QueueService;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MontirController extends Controller
{
    /**
     * Dashboard Montir: Antrean yang ditugaskan padanya.
     */
    public function dashboard(): View
    {
        $montirId = auth()->id();

        // Antrean aktif yang ditugaskan ke montir ini (atau belum ditugaskan mekanik)
        $activeQueues = Queue::with(['kendaraan.user', 'service', 'queueServices.service'])
            ->where(function ($q) use ($montirId) {
                $q->where('montor_id', $montirId)
                    ->orWhereNull('montor_id');
            })
            ->whereIn('status', ['waiting', 'checking', 'in_service'])
            ->orderByRaw("CASE status WHEN 'in_service' THEN 1 WHEN 'checking' THEN 2 WHEN 'waiting' THEN 3 ELSE 4 END")
            ->orderBy('id', 'asc')
            ->get();

        // Antrean yang selesai hari ini oleh montir ini
        $completedToday = Queue::where('montor_id', $montirId)
            ->where('status', 'completed')
            ->where(function ($q) {
                $q->whereDate('updated_at', today())
                    ->orWhereDate('created_at', today());
            })
            ->count();

        // Riwayat servis selesai oleh montir ini (terbaru berdasarkan waktu selesai)
        $history = Queue::with(['kendaraan.user', 'service', 'queueServices.service'])
            ->where('montor_id', $montirId)
            ->where('status', 'completed')
            ->latest('updated_at')
            ->take(20)
            ->get();

        return view('montir.dashboard', compact('activeQueues', 'completedToday', 'history'));
    }

    /**
     * Update Status Servis oleh Montir.
     */
    public function updateStatus(Request $request, Queue $queue): RedirectResponse
    {
        // Pastikan montir hanya bisa update antrean miliknya (atau yang belum memiliki mekanik)
        if ($queue->montor_id && (int) $queue->montor_id !== (int) auth()->id()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk mengubah antrean ini.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:checking,in_service,completed'],
            'catatan_servis' => ['nullable', 'string', 'max:1000'],
        ]);

        // Jika antrean belum memiliki mekanik, otomatis tugaskan ke montir yang memproses
        if (! $queue->montor_id) {
            $validated['montor_id'] = auth()->id();
        }

        $queue->update($validated);

        $statusLabel = match ($validated['status']) {
            'checking' => 'Pengecekan Awal',
            'in_service' => 'Dalam Proses Servis',
            'completed' => 'Servis Selesai',
            default => $validated['status'],
        };

        return redirect()
            ->back(fallback: route('montir.dashboard'))
            ->with('success', "Status antrean {$queue->nomor_antrean} diperbarui: {$statusLabel}.");
    }

    /**
     * Detail Antrean untuk Montir (read & update catatan, tambah/ubah layanan servis).
     */
    public function show(Queue $queue): View
    {
        $queue->load(['kendaraan.user', 'service', 'queueServices.service']);
        $availableServices = Service::orderBy('nama_layanan')->get();

        return view('montir.show', compact('queue', 'availableServices'));
    }

    /**
     * Montir Menambah/Merekomendasikan Layanan Servis Berdasarkan Pemeriksaan.
     */
    public function addService(Request $request, Queue $queue): RedirectResponse
    {
        if ($queue->montor_id && (int) $queue->montor_id !== (int) auth()->id()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk mengubah antrean ini.');
        }

        if (in_array($queue->status, ['completed', 'cancelled'])) {
            return back()->with('error', 'Tidak dapat menambah layanan pada antrean yang sudah selesai atau dibatalkan.');
        }

        $validated = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'service_id.required' => 'Pilih jenis layanan servis yang akan ditambahkan.',
        ]);

        $service = Service::findOrFail($validated['service_id']);

        if (! $queue->montor_id) {
            $queue->update(['montor_id' => auth()->id()]);
        }

        QueueService::create([
            'queue_id' => $queue->id,
            'service_id' => $service->id,
            'biaya' => $service->biaya,
            'status' => 'pending', // Menunggu konfirmasi persetujuan pelanggan
            'catatan' => $validated['catatan'] ?: 'Rekomendasi tambahan hasil pemeriksaan teknis montir',
            'added_by' => 'montor',
        ]);

        return back()->with('success', "Layanan '{$service->nama_layanan}' berhasil ditambahkan ke antrean dan dikirim ke pelanggan untuk konfirmasi.");
    }

    /**
     * Hapus Layanan Servis dari Antrean oleh Montir.
     */
    public function deleteService(Queue $queue, QueueService $queueService): RedirectResponse
    {
        if ($queue->montor_id && (int) $queue->montor_id !== (int) auth()->id()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk mengubah antrean ini.');
        }

        if ($queueService->queue_id !== $queue->id) {
            return back()->with('error', 'Layanan tidak valid untuk antrean ini.');
        }

        if ($queue->transaction()->exists()) {
            return back()->with('error', 'Layanan tidak dapat dihapus karena transaksi sudah selesai dibayar.');
        }

        $namaLayanan = $queueService->service->nama_layanan ?? 'Layanan';
        $queueService->delete();

        return back()->with('success', "Layanan '{$namaLayanan}' berhasil dihapus dari antrean.");
    }
}
