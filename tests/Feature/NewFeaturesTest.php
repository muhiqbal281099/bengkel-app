<?php

namespace Tests\Feature;

use App\Models\Kendaraan;
use App\Models\Queue;
use App\Models\QueueService;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private User $petugas;

    private User $montir;

    private User $kasir;

    private User $pelanggan;

    private Service $service1;

    private Service $service2;

    private Kendaraan $kendaraan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->petugas = User::factory()->create(['role' => 'petugas']);
        $this->montir = User::factory()->create(['role' => 'montor']);
        $this->kasir = User::factory()->create(['role' => 'kasir']);
        $this->pelanggan = User::factory()->create(['role' => 'pelanggan']);

        $this->service1 = Service::create([
            'nama_layanan' => 'Ganti Oli Mesin',
            'biaya' => 50000,
            'durasi_estimasi' => 20,
        ]);

        $this->service2 = Service::create([
            'nama_layanan' => 'Tune Up Ringan',
            'biaya' => 75000,
            'durasi_estimasi' => 30,
        ]);

        $this->kendaraan = Kendaraan::create([
            'user_id' => $this->pelanggan->id,
            'no_polisi' => 'B 9999 PRO',
            'merk' => 'Honda',
            'model' => 'Vario 160',
            'tahun' => 2023,
        ]);
    }

    /**
     * 1. Petugas dapat memilih jenis layanan lebih dari 1.
     */
    public function test_petugas_can_select_multiple_services_when_registering_queue(): void
    {
        $payload = [
            'mode' => 'existing',
            'kendaraan_id' => $this->kendaraan->id,
            'service_ids' => [$this->service1->id, $this->service2->id],
            'montor_id' => $this->montir->id,
            'catatan_servis' => 'Ganti oli mesin dan tune up',
        ];

        $response = $this->actingAs($this->petugas)->post(route('petugas.antrean.store'), $payload);

        $response->assertRedirect(route('petugas.dashboard'));

        $queue = Queue::where('kendaraan_id', $this->kendaraan->id)->first();
        $this->assertNotNull($queue);
        $this->assertEquals(2, $queue->queueServices()->count());
        $this->assertEquals(125000, $queue->total_service_cost);
        $this->assertStringContainsString('Ganti Oli Mesin', $queue->service_names);
        $this->assertStringContainsString('Tune Up Ringan', $queue->service_names);
    }

    /**
     * 2. Montir dapat menandai selesai antrean.
     */
    public function test_montir_can_mark_queue_as_completed(): void
    {
        $queue = Queue::create([
            'nomor_antrean' => 'A-001',
            'kendaraan_id' => $this->kendaraan->id,
            'service_id' => $this->service1->id,
            'montor_id' => $this->montir->id,
            'status' => 'in_service',
        ]);

        $response = $this->actingAs($this->montir)->patch(route('montir.antrean.update-status', $queue), [
            'status' => 'completed',
            'catatan_servis' => 'Servis selesai dilakukan dengan baik',
        ]);

        $response->assertRedirect(route('montir.dashboard'));
        $this->assertEquals('completed', $queue->fresh()->status);
        $this->assertEquals('Servis selesai dilakukan dengan baik', $queue->fresh()->catatan_servis);
    }

    /**
     * 3. Montir dapat menambah layanan servis berdasarkan pemeriksaan.
     */
    public function test_montir_can_add_service_based_on_inspection(): void
    {
        $queue = Queue::create([
            'nomor_antrean' => 'A-002',
            'kendaraan_id' => $this->kendaraan->id,
            'service_id' => $this->service1->id,
            'montor_id' => $this->montir->id,
            'status' => 'checking',
        ]);

        $response = $this->actingAs($this->montir)->post(route('montir.antrean.services.store', $queue), [
            'service_id' => $this->service2->id,
            'catatan' => 'Busi kotor dan filter udara perlu pembersihan',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('queue_services', [
            'queue_id' => $queue->id,
            'service_id' => $this->service2->id,
            'status' => 'pending',
            'added_by' => 'montor',
        ]);
    }

    /**
     * 4. Pelanggan dapat melihat dashboard dengan identitas dan status servis.
     */
    public function test_pelanggan_can_access_dashboard_and_see_identity_and_vehicles(): void
    {
        $response = $this->actingAs($this->pelanggan)->get(route('pelanggan.dashboard'));

        $response->assertStatus(200);
        $response->assertSee($this->pelanggan->name);
        $response->assertSee($this->pelanggan->email);
        $response->assertSee($this->kendaraan->no_polisi);
        $response->assertSee('Mode Gelap'); // Default mode terang, tombol ganti mode gelap tersedia
    }

    /**
     * 5. Pelanggan dapat menerima (konfirmasi) rekomendasi servis dari montir.
     */
    public function test_pelanggan_can_accept_service_recommendation(): void
    {
        $queue = Queue::create([
            'nomor_antrean' => 'A-003',
            'kendaraan_id' => $this->kendaraan->id,
            'service_id' => $this->service1->id,
            'montor_id' => $this->montir->id,
            'status' => 'in_service',
        ]);

        $pendingService = QueueService::create([
            'queue_id' => $queue->id,
            'service_id' => $this->service2->id,
            'biaya' => $this->service2->biaya,
            'status' => 'pending',
            'added_by' => 'montor',
            'catatan' => 'Rekomendasi tambahan dari montir',
        ]);

        $response = $this->actingAs($this->pelanggan)->post(route('pelanggan.service.confirm', $pendingService), [
            'decision' => 'accept',
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals('confirmed', $pendingService->fresh()->status);
    }

    /**
     * 6. Pelanggan dapat menolak rekomendasi servis dari montir.
     */
    public function test_pelanggan_can_reject_service_recommendation(): void
    {
        $queue = Queue::create([
            'nomor_antrean' => 'A-004',
            'kendaraan_id' => $this->kendaraan->id,
            'service_id' => $this->service1->id,
            'montor_id' => $this->montir->id,
            'status' => 'in_service',
        ]);

        $pendingService = QueueService::create([
            'queue_id' => $queue->id,
            'service_id' => $this->service2->id,
            'biaya' => $this->service2->biaya,
            'status' => 'pending',
            'added_by' => 'montor',
            'catatan' => 'Rekomendasi tambahan dari montir',
        ]);

        $response = $this->actingAs($this->pelanggan)->post(route('pelanggan.service.confirm', $pendingService), [
            'decision' => 'reject',
        ]);

        $response->assertSessionHas('info');
        $this->assertEquals('rejected', $pendingService->fresh()->status);
    }

    /**
     * 7. Kasir riwayat transaksi default menampilkan seluruh riwayat transaksi.
     */
    public function test_kasir_transaction_history_defaults_to_all_transactions(): void
    {
        $queueYesterday = Queue::create([
            'nomor_antrean' => 'A-YESTERDAY',
            'kendaraan_id' => $this->kendaraan->id,
            'service_id' => $this->service1->id,
            'status' => 'completed',
            'created_at' => now()->subDays(5),
        ]);

        $transYesterday = Transaction::create([
            'queue_id' => $queueYesterday->id,
            'kasir_id' => $this->kasir->id,
            'total_biaya_jasa' => 50000,
            'total_biaya_sparepart' => 0,
            'total_pembayaran' => 50000,
            'metode_pembayaran' => 'cash',
            'created_at' => now()->subDays(5),
        ]);

        $response = $this->actingAs($this->kasir)->get(route('kasir.transactions.index'));

        $response->assertStatus(200);
        $response->assertSee('A-YESTERDAY');
        $response->assertSee('Semua Riwayat (Default)');
    }

    /**
     * 8. Kasir dapat memfilter riwayat transaksi berdasarkan hari, minggu, dan bulan.
     */
    public function test_kasir_can_filter_transaction_history_by_date(): void
    {
        $queuePast = Queue::create([
            'nomor_antrean' => 'A-PAST',
            'kendaraan_id' => $this->kendaraan->id,
            'service_id' => $this->service1->id,
            'status' => 'completed',
        ]);
        $queuePast->created_at = '2026-01-10 10:00:00';
        $queuePast->save();

        $transPast = new Transaction([
            'queue_id' => $queuePast->id,
            'kasir_id' => $this->kasir->id,
            'total_biaya_jasa' => 50000,
            'total_biaya_sparepart' => 0,
            'total_pembayaran' => 50000,
            'metode_pembayaran' => 'cash',
        ]);
        $transPast->created_at = '2026-01-10 10:00:00';
        $transPast->save();

        // Filter tanggal hari ini -> A-PAST tidak boleh muncul
        $response = $this->actingAs($this->kasir)->get(route('kasir.transactions.index', [
            'periode' => 'hari',
            'tanggal' => date('Y-m-d'),
        ]));

        $response->assertStatus(200);
        $response->assertDontSee('A-PAST');

        // Filter tanggal 2026-01-10 -> A-PAST harus muncul
        $responsePast = $this->actingAs($this->kasir)->get(route('kasir.transactions.index', [
            'periode' => 'hari',
            'tanggal' => '2026-01-10',
        ]));

        $responsePast->assertStatus(200);
        $responsePast->assertSee('A-PAST');
    }

    /**
     * 9. Jika servis ditandai selesai oleh montir tetapi belum dibayar di kasir,
     * status servis tetap berjalan dengan keterangan "Silakan bayar di kasir".
     * Setelah pembayaran selesai, baru dianggap benar-benar selesai (masuk riwayat).
     */
    public function test_service_finished_by_mechanic_stays_in_progress_until_paid_at_cashier(): void
    {
        // 1. Antrean yang ditandai selesai oleh montir, tetapi BELUM bayar di kasir
        $queueUnpaid = Queue::create([
            'nomor_antrean' => 'A-UNPAID',
            'kendaraan_id' => $this->kendaraan->id,
            'service_id' => $this->service1->id,
            'montor_id' => $this->montir->id,
            'status' => 'completed',
        ]);

        // Antrean belum bayar TETAP BERJALAN di "Servis Berjalan" & "Beranda" dengan teks "Silakan bayar di kasir"
        $responseActive = $this->actingAs($this->pelanggan)->get(route('pelanggan.active'));
        $responseActive->assertStatus(200);
        $responseActive->assertSee('A-UNPAID');
        $responseActive->assertSee('Silakan Bayar di Kasir');

        $responseDashboard = $this->actingAs($this->pelanggan)->get(route('pelanggan.dashboard'));
        $responseDashboard->assertStatus(200);
        $responseDashboard->assertSee('A-UNPAID');
        $responseDashboard->assertSee('Silakan Bayar di Kasir');

        // Belum masuk ke Riwayat Servis karena belum melakukan pembayaran di kasir
        $responseHistoryBefore = $this->actingAs($this->pelanggan)->get(route('pelanggan.history'));
        $responseHistoryBefore->assertStatus(200);
        $responseHistoryBefore->assertDontSee('A-UNPAID');

        // 2. Pembayaran diselesaikan di kasir
        $trans = Transaction::create([
            'queue_id' => $queueUnpaid->id,
            'kasir_id' => $this->kasir->id,
            'total_biaya_jasa' => 50000,
            'total_biaya_sparepart' => 0,
            'total_pembayaran' => 50000,
            'metode_pembayaran' => 'cash',
        ]);

        // Setelah pembayaran selesai, antrean keluar dari "Servis Berjalan"
        $responseActiveAfter = $this->actingAs($this->pelanggan)->get(route('pelanggan.active'));
        $responseActiveAfter->assertStatus(200);
        $responseActiveAfter->assertDontSee('A-UNPAID');

        // Dan resmi masuk ke "Riwayat Servis" sebagai servis yang benar-benar selesai
        $responseHistoryAfter = $this->actingAs($this->pelanggan)->get(route('pelanggan.history'));
        $responseHistoryAfter->assertStatus(200);
        $responseHistoryAfter->assertSee('A-UNPAID');
        $responseHistoryAfter->assertSee('LUNAS');
    }

    /**
     * 10. Pelanggan dapat membuka menu Riwayat Servis dan melihat nota.
     */
    public function test_pelanggan_can_access_history_page_and_view_receipt(): void
    {
        $queueHist = Queue::create([
            'nomor_antrean' => 'A-HIST',
            'kendaraan_id' => $this->kendaraan->id,
            'service_id' => $this->service1->id,
            'montor_id' => $this->montir->id,
            'status' => 'completed',
        ]);

        $trans = Transaction::create([
            'queue_id' => $queueHist->id,
            'kasir_id' => $this->kasir->id,
            'total_biaya_jasa' => 50000,
            'total_biaya_sparepart' => 0,
            'total_pembayaran' => 50000,
            'metode_pembayaran' => 'cash',
        ]);

        $response = $this->actingAs($this->pelanggan)->get(route('pelanggan.history'));

        $response->assertStatus(200);
        $response->assertSee('A-HIST');
        $response->assertSee('Riwayat Servis Sepeda Motor');
        $response->assertSee('Cetak / Buka Nota');

        $receiptResponse = $this->actingAs($this->pelanggan)->get(route('pelanggan.receipt', $trans));
        $receiptResponse->assertStatus(200);
        $receiptResponse->assertSee('NOTA-'.str_pad($trans->id, 5, '0', STR_PAD_LEFT));
    }
}
