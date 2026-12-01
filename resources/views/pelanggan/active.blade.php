@extends('layouts.pelanggan')

@section('title', 'Servis Berjalan')

@section('styles')
<style>
    .active-service-card {
        background: var(--surface);
        border: 2px solid var(--border-color);
        border-radius: 18px;
        padding: 1.8rem;
        margin-bottom: 1.8rem;
        box-shadow: var(--shadow-md);
        transition: all 0.25s ease;
    }
    .active-service-card:hover {
        border-color: var(--primary);
    }
    .stepper-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
        margin: 2.2rem 1rem 1.6rem 1rem;
    }
    .stepper-progress-bar {
        position: absolute;
        top: 22px;
        left: 3rem;
        right: 3rem;
        height: 4px;
        background: var(--border-color);
        z-index: 1;
    }
    .stepper-progress-fill {
        height: 100%;
        background: var(--primary);
        transition: width 0.4s ease;
    }
    .step-node {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        min-width: 90px;
    }
    .step-circle {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: var(--surface-secondary);
        border: 3px solid var(--border-color);
        color: var(--text-dim);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1rem;
        transition: all 0.3s ease;
    }
    .step-node.completed .step-circle {
        background: var(--success);
        border-color: var(--success);
        color: #fff;
    }
    .step-node.active .step-circle {
        background: var(--primary);
        border-color: var(--primary);
        color: #fff;
        box-shadow: 0 0 0 6px var(--primary-light);
    }
    .step-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--text-muted);
        margin-top: 0.6rem;
    }
    .step-node.active .step-title {
        color: var(--primary);
        font-weight: 800;
    }
    .step-node.completed .step-title {
        color: var(--success);
        font-weight: 800;
    }
    .plate-badge {
        background: var(--text-main);
        color: var(--bg-body);
        padding: 0.25rem 0.65rem;
        border-radius: 6px;
        font-weight: 900;
        letter-spacing: 0.8px;
        font-size: 0.85rem;
    }
    .recommendation-banner {
        background: rgba(217, 119, 6, 0.08);
        border: 1.5px solid var(--warning);
        border-radius: 16px;
        padding: 1.4rem;
        margin-bottom: 2rem;
    }
    .recommendation-item {
        background: var(--surface);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 1.1rem;
        margin-top: 0.8rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }
</style>
@endsection

@section('content')

    <!-- HEADER HALAMAN SERVIS BERJALAN -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 1.85rem; font-weight: 900; letter-spacing: -0.5px; color: var(--text-main); margin: 0;">
                ⚙️ Progress Servis Berjalan
            </h2>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin-top: 0.2rem;">
                Pantau langsung status dan tahapan pengerjaan sepeda motor Anda di bengkel secara real-time.
            </p>
        </div>
        <div style="display: flex; gap: 0.8rem; align-items: center;">
            <a href="{{ route('pelanggan.history') }}" class="btn btn-secondary">
                📜 Buka Riwayat Servis
            </a>
            <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-secondary">
                🏠 Beranda
            </a>
        </div>
    </div>

    <!-- NOTIFIKASI REKOMENDASI DARI MONTIR (JIKA ADA YANG PENDING) -->
    @if($pendingServices->isNotEmpty())
        <div class="recommendation-banner">
            <div style="display: flex; align-items: center; gap: 0.8rem;">
                <span style="font-size: 1.6rem;">⚠️</span>
                <div>
                    <h3 style="font-size: 1.25rem; font-weight: 900; color: var(--warning); margin: 0;">
                        Konfirmasi Diperlukan: Rekomendasi Servis Tambahan
                    </h3>
                    <p style="font-size: 0.9rem; color: var(--text-main); margin-top: 0.2rem;">
                        Setelah melakukan pemeriksaan teknis fisik sepeda motor, montir merekomendasikan tindakan/layanan servis tambahan di bawah ini:
                    </p>
                </div>
            </div>

            <div style="margin-top: 1rem;">
                @foreach($pendingServices as $pending)
                    <div class="recommendation-item">
                        <div style="flex: 1; min-width: 250px;">
                            <div style="display: flex; align-items: center; gap: 0.6rem; margin-bottom: 0.3rem;">
                                <span class="plate-badge" style="font-size: 0.82rem; padding: 0.2rem 0.5rem;">
                                    {{ $pending->queue->kendaraan->no_polisi ?? '-' }}
                                </span>
                                <span style="font-size: 0.85rem; color: var(--text-dim); font-weight: 600;">
                                    Antrean {{ $pending->queue->nomor_antrean }} &bull; Mekanik: <strong>{{ $pending->queue->montor->name ?? 'Montir Bengkel' }}</strong>
                                </span>
                            </div>

                            <div style="font-size: 1.15rem; font-weight: 900; color: var(--text-main);">
                                {{ $pending->service->nama_layanan ?? 'Servis Tambahan' }}
                                <span style="font-size: 0.95rem; color: var(--primary); font-weight: 800; margin-left: 0.5rem;">
                                    (Rp {{ number_format($pending->biaya, 0, ',', '.') }})
                                </span>
                            </div>

                            <div style="margin-top: 0.4rem; padding: 0.6rem 0.9rem; background: var(--surface-secondary); border-radius: 8px; border-left: 3px solid var(--warning); font-size: 0.88rem; color: var(--text-muted);">
                                <strong>Alasan Montir:</strong> {{ $pending->catatan ?: 'Ditemukan indikasi komponen aus / perlu tindakan servis berdasarkan hasil pemeriksaan.' }}
                            </div>
                        </div>

                        <!-- MENU KONFIRMASI (TERIMA / TOLAK) -->
                        <div style="display: flex; gap: 0.8rem; align-items: center;">
                            <!-- Form Tolak -->
                            <form method="POST" action="{{ route('pelanggan.service.confirm', $pending) }}"
                                  onsubmit="return confirm('Apakah Anda yakin ingin MENOLAK rekomendasi layanan ini?')">
                                @csrf
                                <input type="hidden" name="decision" value="reject">
                                <button type="submit" class="btn btn-danger btn-sm" style="padding: 0.6rem 1.1rem; font-weight: 700;">
                                    ✕ Tolak
                                </button>
                            </form>

                            <!-- Form Terima -->
                            <form method="POST" action="{{ route('pelanggan.service.confirm', $pending) }}">
                                @csrf
                                <input type="hidden" name="decision" value="accept">
                                <button type="submit" class="btn btn-success btn-sm" style="padding: 0.6rem 1.2rem; font-weight: 700;">
                                    ✓ Setujui Rekomendasi
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- LIST SERVIS SEDANG BERJALAN -->
    @forelse($activeQueues as $q)
        @php
            $isCompleted = $q->status === 'completed';

            $statusStep = match($q->status) {
                'completed' => 4,
                'in_service' => 3,
                'checking' => 2,
                default => 1,
            };

            $percent = match($statusStep) {
                1 => 15,
                2 => 45,
                3 => 78,
                4 => 100,
                default => 15,
            };
        @endphp
        <div class="active-service-card" style="{{ $isCompleted ? 'border-color: var(--warning); box-shadow: 0 4px 20px rgba(217,119,6,0.12);' : '' }}">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1.2rem;">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="background: {{ $isCompleted ? 'var(--warning)' : 'var(--primary)' }}; color: white; border-radius: 12px; padding: 0.6rem 1rem; font-size: 1.3rem; font-weight: 900; min-width: 85px; text-align: center;">
                        {{ $q->nomor_antrean }}
                    </div>
                    <div>
                        <div style="font-size: 1.2rem; font-weight: 800; color: var(--text-main);">
                            {{ $q->kendaraan->merk }} {{ $q->kendaraan->model }}
                            <span style="font-size: 0.95rem; color: {{ $isCompleted ? 'var(--warning)' : 'var(--primary)' }}; font-weight: 700;">({{ $q->kendaraan->no_polisi }})</span>
                        </div>
                        <div style="font-size: 0.88rem; color: var(--text-muted); margin-top: 0.15rem;">
                            Mekanik: <strong>{{ $q->montor->name ?? 'Menunggu Penugasan Montir' }}</strong> &bull; Didaftarkan: {{ $q->created_at->format('H:i, d M Y') }}
                        </div>
                    </div>
                </div>

                <div>
                    @php
                        $badgeClass = match($q->status) {
                            'completed' => 'badge-waiting',
                            'in_service' => 'badge-service',
                            'checking' => 'badge-checking',
                            default => 'badge-waiting',
                        };
                        $statusText = match($q->status) {
                            'completed' => 'Silakan Bayar di Kasir',
                            'in_service' => 'Dalam Pengerjaan Servis',
                            'checking' => 'Dalam Pemeriksaan Teknis',
                            default => 'Antrean Menunggu',
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}" style="font-size: 0.88rem; padding: 0.4rem 0.9rem; {{ $isCompleted ? 'background: rgba(217, 119, 6, 0.15); color: var(--warning); border: 1.5px solid var(--warning); font-weight: 800;' : '' }}">
                        @if($isCompleted) 💳 @endif {{ $statusText }}
                    </span>
                </div>
            </div>

            <!-- VISUAL STEPPER TRACKER -->
            <div class="stepper-container">
                <div class="stepper-progress-bar">
                    <div class="stepper-progress-fill" style="width: {{ $percent }}%; {{ $isCompleted ? 'background: var(--warning);' : '' }}"></div>
                </div>

                <!-- STEP 1: MENUNGGU -->
                <div class="step-node {{ $statusStep >= 1 ? ($statusStep == 1 ? 'active' : 'completed') : '' }}">
                    <div class="step-circle">
                        @if($statusStep > 1) ✓ @else 1 @endif
                    </div>
                    <div class="step-title">Menunggu Antrean</div>
                </div>

                <!-- STEP 2: PENGECEKAN -->
                <div class="step-node {{ $statusStep >= 2 ? ($statusStep == 2 ? 'active' : 'completed') : '' }}">
                    <div class="step-circle">
                        @if($statusStep > 2) ✓ @else 2 @endif
                    </div>
                    <div class="step-title">Pemeriksaan Teknis</div>
                </div>

                <!-- STEP 3: PROSES SERVIS -->
                <div class="step-node {{ $statusStep >= 3 ? ($statusStep == 3 ? 'active' : 'completed') : '' }}">
                    <div class="step-circle">
                        @if($statusStep > 3) ✓ @else 3 @endif
                    </div>
                    <div class="step-title">Pengerjaan Servis</div>
                </div>

                <!-- STEP 4: SELESAI & KASIR -->
                <div class="step-node {{ $statusStep >= 4 ? 'active' : '' }}">
                    <div class="step-circle" style="{{ $isCompleted ? 'background: var(--warning); border-color: var(--warning); color: #fff; box-shadow: 0 0 0 6px rgba(217,119,6,0.18);' : '' }}">
                        @if($statusStep >= 4) ✓ @else 4 @endif
                    </div>
                    <div class="step-title" style="{{ $isCompleted ? 'color: var(--warning); font-weight: 800;' : '' }}">Silakan Bayar di Kasir</div>
                </div>
            </div>

            <!-- BANNER KETERANGAN JIKA STATUS SELESAI OLEH MONTIR TAPI BELUM BAYAR -->
            @if($isCompleted)
                <div style="background: rgba(217, 119, 6, 0.08); border: 1.5px solid var(--warning); border-radius: 12px; padding: 1rem 1.3rem; margin-top: 1.2rem; display: flex; align-items: center; gap: 0.85rem;">
                    <div style="width: 38px; height: 38px; border-radius: 50%; background: var(--warning); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; font-weight: 900; flex-shrink: 0;">
                        💳
                    </div>
                    <div>
                        <strong style="color: var(--warning); font-size: 1.02rem;">
                            Pengerjaan Servis Selesai &bull; Silakan Bayar di Kasir
                        </strong>
                        <div style="font-size: 0.88rem; color: var(--text-main); margin-top: 0.15rem;">
                            Sepeda motor Anda telah selesai diperiksa dan diservis oleh montir. Silakan menuju meja kasir untuk menyelesaikan transaksi pembayaran dan mengambil sepeda motor Anda.
                        </div>
                    </div>
                </div>
            @endif

            <!-- RINCIAN LAYANAN SERVIS -->
            <div style="background: var(--surface-secondary); border-radius: 12px; padding: 1.2rem; margin-top: 1.2rem;">
                <div style="font-size: 0.85rem; font-weight: 800; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.6rem;">
                    Rincian Layanan Servis:
                </div>
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    @forelse($q->queueServices as $qs)
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.35rem 0; border-bottom: 1px dashed var(--border-color);">
                            <div>
                                <span style="font-weight: 700; color: var(--text-main);">{{ $qs->service->nama_layanan ?? 'Servis' }}</span>
                                @if($qs->status === 'confirmed')
                                    <span class="badge badge-completed" style="font-size: 0.72rem; margin-left: 0.4rem;">Disetujui</span>
                                @elseif($qs->status === 'pending')
                                    <span class="badge badge-waiting" style="font-size: 0.72rem; margin-left: 0.4rem;">Menunggu Konfirmasi Anda</span>
                                @elseif($qs->status === 'rejected')
                                    <span class="badge badge-cancelled" style="font-size: 0.72rem; margin-left: 0.4rem;">Ditolak</span>
                                @endif
                                @if($qs->catatan)
                                    <div style="font-size: 0.8rem; color: var(--text-dim);">{{ $qs->catatan }}</div>
                                @endif
                            </div>
                            <div style="font-weight: 800; color: var(--primary);">
                                Rp {{ number_format($qs->biaya, 0, ',', '.') }}
                            </div>
                        </div>
                    @empty
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: 700;">{{ $q->service->nama_layanan ?? 'Servis Umum' }}</span>
                            <span style="font-weight: 800; color: var(--primary);">Rp {{ number_format($q->service->biaya ?? 0, 0, ',', '.') }}</span>
                        </div>
                    @endforelse
                </div>

                @if($q->catatan_servis)
                    <div style="margin-top: 1rem; padding-top: 0.8rem; border-top: 1px solid var(--border-color); font-size: 0.88rem; color: var(--text-main);">
                        <strong>Catatan Montir:</strong> {{ $q->catatan_servis }}
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="card" style="text-align: center; padding: 3.5rem 1.5rem; color: var(--text-dim);">
            <div style="font-size: 3.2rem; margin-bottom: 0.8rem;">🏍️</div>
            <h3 style="font-weight: 800; font-size: 1.3rem; color: var(--text-main); margin-bottom: 0.4rem;">
                Tidak Ada Servis yang Sedang Berjalan
            </h3>
            <p style="font-size: 0.95rem; max-width: 520px; margin: 0 auto; line-height: 1.5;">
                Saat ini tidak ada sepeda motor Anda yang sedang diservis atau dalam antrean bengkel.
                Seluruh pengerjaan yang telah selesai tersimpan rapi di menu Riwayat Servis.
            </p>
            <div style="margin-top: 1.6rem; display: flex; gap: 0.8rem; justify-content: center;">
                <a href="{{ route('pelanggan.history') }}" class="btn btn-primary" style="font-weight: 700;">
                    📜 Buka Riwayat Servis Selesai
                </a>
                <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-secondary" style="font-weight: 700;">
                    🏠 Kembali ke Beranda
                </a>
            </div>
        </div>
    @endforelse

@endsection
