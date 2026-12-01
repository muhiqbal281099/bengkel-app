@extends('layouts.montir')

@section('title', 'Detail Antrean ' . $queue->nomor_antrean)

@section('content')
<div class="page-header">
    <div class="page-title">
        <h2>Detail Antrean {{ $queue->nomor_antrean }}</h2>
        <p>Lihat detail sepeda motor, lakukan pemeriksaan teknis, dan kelola jenis layanan servis.</p>
    </div>
    <div class="page-actions" style="display: flex; gap: 0.6rem; align-items: center; flex-wrap: wrap;">
        <a href="{{ route('montir.dashboard') }}" class="btn btn-secondary">&larr; Kembali</a>

        @if($queue->status === 'waiting')
            <form method="POST" action="{{ route('montir.antrean.update-status', $queue) }}" style="margin:0;">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="checking">
                <button type="submit" class="btn btn-sm" style="background: #0284c7; color: white;">
                    Mulai Pengecekan
                </button>
            </form>
        @elseif($queue->status === 'checking')
            <form method="POST" action="{{ route('montir.antrean.update-status', $queue) }}" style="margin:0;">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="in_service">
                <button type="submit" class="btn btn-warning btn-sm">
                    Mulai Pengerjaan Servis
                </button>
            </form>
            <button type="button" class="btn btn-success btn-sm"
                    onclick="openCompleteModal('{{ route('montir.antrean.update-status', $queue) }}', '{{ $queue->nomor_antrean }}')">
                Tandai Selesai
            </button>
        @elseif($queue->status === 'in_service')
            <button type="button" class="btn btn-success btn-sm"
                    onclick="openCompleteModal('{{ route('montir.antrean.update-status', $queue) }}', '{{ $queue->nomor_antrean }}')">
                Tandai Selesai
            </button>
        @endif
    </div>
</div>

<!-- INFORMASI SEPEDA MOTOR & STATISTIK -->
<div class="card">
    <div class="card-header">
        <h3>Informasi Sepeda Motor & Pelanggan</h3>
        @php
            $badgeClass = match($queue->status) {
                'waiting'    => 'badge-waiting',
                'checking'   => 'badge-checking',
                'in_service' => 'badge-service',
                'completed'  => 'badge-completed',
                'cancelled'  => 'badge-cancelled',
                default      => '',
            };
            $statusLabel = match($queue->status) {
                'waiting'    => 'Menunggu',
                'checking'   => 'Pengecekan',
                'in_service' => 'Dalam Servis',
                'completed'  => 'Selesai',
                'cancelled'  => 'Dibatalkan',
                default      => $queue->status,
            };
        @endphp
        <span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
        <div>
            @foreach([
                ['Nomor Antrean', $queue->nomor_antrean],
                ['Pelanggan', $queue->kendaraan->user->name ?? 'Walk-in'],
                ['No. Polisi', $queue->kendaraan->no_polisi],
                ['Sepeda Motor', $queue->kendaraan->merk . ' ' . $queue->kendaraan->model . ' (' . $queue->kendaraan->tahun . ')'],
            ] as [$label, $value])
                <div style="display: flex; gap: 1rem; padding: 0.65rem 0; border-bottom: 1px solid var(--border-color); align-items: center;">
                    <span style="font-size: 0.82rem; font-weight: 700; color: var(--text-dim); text-transform: uppercase; letter-spacing: 0.5px; width: 45%; flex-shrink: 0;">{{ $label }}</span>
                    <span style="font-weight: 600;">{{ $value }}</span>
                </div>
            @endforeach
        </div>
        <div>
            @foreach([
                ['Layanan Utama', $queue->service_names],
                ['Total Biaya Jasa', 'Rp ' . number_format($queue->total_service_cost, 0, ',', '.')],
                ['Mekanik', $queue->montor->name ?? 'Belum Ditugaskan'],
                ['Waktu Daftar', $queue->created_at->format('d/m/Y H:i')],
            ] as [$label, $value])
                <div style="display: flex; gap: 1rem; padding: 0.65rem 0; border-bottom: 1px solid var(--border-color); align-items: center;">
                    <span style="font-size: 0.82rem; font-weight: 700; color: var(--text-dim); text-transform: uppercase; letter-spacing: 0.5px; width: 45%; flex-shrink: 0;">{{ $label }}</span>
                    <span style="font-weight: 600;">{{ $value }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- KELOLA JENIS LAYANAN SERVIS (HASIL PEMERIKSAAN) -->
<div class="card">
    <div class="card-header">
        <div>
            <h3>Daftar Layanan Servis</h3>
            <p style="font-size: 0.88rem; color: var(--text-muted); margin-top: 0.2rem;">
                Mekanik dapat merubah atau merekomendasikan tambahan jenis servis setelah melakukan pemeriksaan sepeda motor.
            </p>
        </div>
    </div>

    <!-- TABEL LAYANAN YANG ADA -->
    <div class="table-responsive" style="margin-bottom: 1.5rem;">
        <table class="table">
            <thead>
                <tr>
                    <th>Layanan Servis</th>
                    <th>Biaya Jasa</th>
                    <th>Status Persetujuan</th>
                    <th>Catatan Pemeriksaan</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($queue->queueServices as $qs)
                    <tr>
                        <td>
                            <strong style="color: var(--text-main);">{{ $qs->service->nama_layanan ?? 'Servis' }}</strong>
                            <div style="font-size: 0.8rem; color: var(--text-dim);">
                                Ditambahkan oleh: {{ ucfirst($qs->added_by) }} &bull; Estimasi: {{ $qs->service->durasi_estimasi ?? '-' }} mnt
                            </div>
                        </td>
                        <td style="font-weight: 700; color: var(--accent);">
                            Rp {{ number_format($qs->biaya, 0, ',', '.') }}
                        </td>
                        <td>
                            @if($qs->status === 'confirmed')
                                <span class="badge badge-completed">Disetujui Pelanggan</span>
                            @elseif($qs->status === 'pending')
                                <span class="badge badge-waiting">Menunggu Konfirmasi</span>
                            @elseif($qs->status === 'rejected')
                                <span class="badge badge-cancelled">Ditolak Pelanggan</span>
                            @endif
                        </td>
                        <td style="font-size: 0.88rem; color: var(--text-muted);">
                            {{ $qs->catatan ?: '—' }}
                        </td>
                        <td style="text-align: right;">
                            @if(!in_array($queue->status, ['completed', 'cancelled']))
                                <form method="POST" action="{{ route('montir.antrean.services.destroy', [$queue, $qs]) }}"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan ini dari antrean?')" style="margin:0;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus Layanan">
                                        Hapus
                                    </button>
                                </form>
                            @else
                                <span style="font-size: 0.8rem; color: var(--text-dim);">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--text-dim); padding: 1.5rem;">
                            Belum ada rincian layanan servis.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- FORM TAMBAH LAYANAN HASIL PEMERIKSAAN -->
    @if(!in_array($queue->status, ['completed', 'cancelled']))
        <div style="background: var(--surface-secondary); border: 1.5px dashed var(--border-color); border-radius: 14px; padding: 1.5rem;">
            <h4 style="font-size: 1.05rem; font-weight: 800; margin-bottom: 0.4rem; color: var(--text-main);">
                + Rekomendasikan / Tambah Layanan Servis Baru (Hasil Pemeriksaan)
            </h4>
            <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.2rem;">
                Jika hasil pengecekan mendapati komponen atau bagian sepeda motor yang memerlukan tindakan servis tambahan, tambahkan di sini. Notifikasi konfirmasi akan langsung dikirimkan ke aplikasi pelanggan.
            </p>

            <form method="POST" action="{{ route('montir.antrean.services.store', $queue) }}">
                @csrf
                <div style="display: grid; grid-template-columns: 1.5fr 2fr auto; gap: 1rem; align-items: flex-end;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="new_service_id" class="form-label">Pilih Jenis Servis *</label>
                        <select name="service_id" id="new_service_id" class="form-control" required>
                            <option value="">-- Pilih Layanan Servis --</option>
                            @foreach($availableServices as $srv)
                                <option value="{{ $srv->id }}">
                                    {{ $srv->nama_layanan }} — Rp {{ number_format($srv->biaya, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="new_catatan" class="form-label">Temuan / Alasan Pemeriksaan</label>
                        <input type="text" name="catatan" id="new_catatan" class="form-control"
                               placeholder="Contoh: Busi sudah berkerak & aus, tarikan motor tersendat...">
                    </div>

                    <div>
                        <button type="submit" class="btn btn-accent" style="white-space: nowrap; padding: 0.72rem 1.2rem;">
                            Ajukan Rekomendasi
                        </button>
                    </div>
                </div>
            </form>
        </div>
    @endif
</div>

<!-- CATATAN & TEMUAN TEKNIS -->
<div class="card">
    <div class="card-header">
        <h3>Catatan & Temuan Teknis Montir</h3>
    </div>

    @if(!in_array($queue->status, ['completed', 'cancelled']))
        <form method="POST" action="{{ route('montir.antrean.update-status', $queue) }}">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="{{ $queue->status }}">

            <div class="form-group">
                <label for="catatan_servis" class="form-label">Catatan Pemeriksaan & Riwayat Pengerjaan</label>
                <textarea name="catatan_servis" id="catatan_servis" class="form-control" rows="4"
                          placeholder="Tulis temuan teknis sepeda motor, keluhan yang sudah diperiksa, bagian yang perlu diperhatikan pelanggan...">{{ $queue->catatan_servis }}</textarea>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.8rem; margin-top: 1rem;">
                <button type="submit" class="btn btn-secondary">Simpan Catatan</button>
                @if($queue->status === 'in_service' || $queue->status === 'checking')
                    <button type="button" class="btn btn-success"
                            onclick="openCompleteModal('{{ route('montir.antrean.update-status', $queue) }}', '{{ $queue->nomor_antrean }}')">
                        Tandai Selesai Servis
                    </button>
                @endif
            </div>
        </form>
    @else
        <div style="padding: 1.2rem; background: var(--surface-secondary); border-radius: 12px; border-left: 4px solid var(--success);">
            <div style="font-size: 0.8rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-dim); margin-bottom: 0.5rem;">
                Catatan Akhir Servis
            </div>
            <p style="color: var(--text-main); font-size: 0.95rem; line-height: 1.6;">{{ $queue->catatan_servis ?? '— Tidak ada catatan khusus —' }}</p>
        </div>
    @endif
</div>

<!-- MODAL KONFIRMASI SELESAI -->
<div class="modal-overlay" id="modal-complete">
    <div class="modal-box">
        <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 0.5rem;">Konfirmasi Servis Selesai</h3>
        <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.2rem;">
            Tandai antrean <strong id="modal-nomer"></strong> sebagai selesai?
            Status antrean akan diperbarui menjadi 'Selesai' dan kasir dapat memproses transaksi pembayaran.
        </p>

        <form method="POST" id="form-complete">
            @csrf @method('PATCH')
            <div class="form-group">
                <label for="catatan_selesai" class="form-label">Catatan Akhir Servis (opsional)</label>
                <textarea name="catatan_servis" id="catatan_selesai" class="form-control" rows="3"
                          placeholder="Contoh: Pengerjaan servis selesai, cek tekanan angin ban normal..."></textarea>
            </div>
            <input type="hidden" name="status" value="completed">
            <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 1rem;">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn btn-success">Konfirmasi Selesai</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openCompleteModal(actionUrl, nomerAntrean) {
        document.getElementById('modal-nomer').textContent = nomerAntrean;
        document.getElementById('form-complete').action = actionUrl;
        document.getElementById('modal-complete').classList.add('active');
    }

    function closeModal() {
        document.getElementById('modal-complete').classList.remove('active');
    }

    // Close modal on overlay click
    document.getElementById('modal-complete').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });
</script>
@endsection

@section('styles')
<style>
    @media (max-width: 850px) {
        div[style*="grid-template-columns: 1fr 1fr"] {
            grid-template-columns: 1fr !important;
        }
        div[style*="grid-template-columns: 1.5fr 2fr auto"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endsection
