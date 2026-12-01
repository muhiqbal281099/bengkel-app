@extends('layouts.pelanggan')

@section('title', 'Riwayat Servis')

@section('styles')
<style>
    .history-card {
        background: var(--surface);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 1.6rem;
        margin-bottom: 1.4rem;
        box-shadow: var(--shadow-sm);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .history-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        border-color: var(--primary);
    }
    .history-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 1rem;
        margin-bottom: 1rem;
    }
    .plate-badge {
        background: var(--text-main);
        color: var(--bg-body);
        padding: 0.3rem 0.7rem;
        border-radius: 8px;
        font-weight: 900;
        letter-spacing: 1px;
        font-size: 0.9rem;
    }
    .detail-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.4rem 0;
        border-bottom: 1px dashed var(--border-color);
        font-size: 0.9rem;
    }
    .detail-item:last-child {
        border-bottom: none;
    }
</style>
@endsection

@section('content')

    <!-- PAGE HEADER -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 1.85rem; font-weight: 900; letter-spacing: -0.5px; color: var(--text-main); margin: 0;">
                📜 Riwayat Servis Sepeda Motor
            </h2>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin-top: 0.2rem;">
                Arsip lengkap seluruh pengerjaan servis sepeda motor Anda yang telah selesai dikerjakan montir maupun lunas di kasir.
            </p>
        </div>
        <div style="display: flex; gap: 0.8rem; align-items: center;">
            <a href="{{ route('pelanggan.active') }}" class="btn btn-secondary">
                ⚙️ Pantau Servis Berjalan
            </a>
            <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-secondary">
                🏠 Beranda
            </a>
        </div>
    </div>

    <!-- DAFTAR RIWAYAT -->
    @forelse($historyQueues as $hist)
        @php
            $isPaid = $hist->transaction !== null;
        @endphp
        <div class="history-card">
            <div class="history-header">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="background: var(--surface-secondary); border: 2px solid var(--border-color); color: var(--text-main); border-radius: 12px; padding: 0.5rem 0.9rem; font-size: 1.25rem; font-weight: 900; min-width: 80px; text-align: center;">
                        {{ $hist->nomor_antrean }}
                    </div>
                    <div>
                        <div style="display: flex; align-items: center; gap: 0.6rem;">
                            <span class="plate-badge">{{ $hist->kendaraan->no_polisi }}</span>
                            <span style="font-size: 1.15rem; font-weight: 800; color: var(--text-main);">
                                {{ $hist->kendaraan->merk }} {{ $hist->kendaraan->model }}
                            </span>
                        </div>
                        <div style="font-size: 0.85rem; color: var(--text-dim); margin-top: 0.2rem;">
                            Selesai pada: <strong>{{ $hist->updated_at->format('d M Y, H:i') }} WIB</strong> &bull; Mekanik: {{ $hist->montor->name ?? '-' }}
                        </div>
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 0.8rem;">
                    @if($isPaid)
                        <span class="badge badge-completed" style="font-size: 0.85rem; padding: 0.4rem 0.8rem;">
                            ✓ LUNAS ({{ strtoupper($hist->transaction->metode_pembayaran) }})
                        </span>
                        <a href="{{ route('pelanggan.receipt', $hist->transaction) }}" target="_blank" class="btn btn-sm btn-primary" style="padding: 0.45rem 1rem; font-weight: 700;">
                            🧾 Cetak / Buka Nota
                        </a>
                    @elseif($hist->status === 'cancelled')
                        <span class="badge badge-cancelled" style="font-size: 0.85rem; padding: 0.4rem 0.8rem;">
                            Dibatalkan
                        </span>
                    @else
                        <span class="badge badge-waiting" style="font-size: 0.85rem; padding: 0.4rem 0.8rem; background: rgba(217, 119, 6, 0.15); color: var(--warning); border: 1px solid var(--warning);">
                            ✓ Selesai Servis (Menunggu Kasir)
                        </span>
                    @endif
                </div>
            </div>

            @if(!$isPaid && $hist->status === 'completed')
                <div style="background: rgba(217, 119, 6, 0.08); border: 1px dashed var(--warning); border-radius: 10px; padding: 0.8rem 1.1rem; margin-bottom: 0.8rem; display: flex; align-items: center; gap: 0.6rem; font-size: 0.88rem; color: var(--text-main);">
                    <span>ℹ️</span>
                    <span><strong>Pengerjaan servis oleh montir telah selesai!</strong> Silakan menuju meja kasir untuk menyelesaikan transaksi pembayaran dan mengambil sepeda motor Anda.</span>
                </div>
            @endif

            <!-- RINCIAN LAYANAN & SPAREPART -->
            <div style="background: var(--surface-secondary); border-radius: 12px; padding: 1.2rem; margin-top: 0.5rem;">
                <div style="font-size: 0.82rem; font-weight: 800; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.6rem; letter-spacing: 0.5px;">
                    Rincian Layanan Servis & Suku Cadang:
                </div>

                <!-- JASA SERVIS -->
                @forelse($hist->queueServices as $qs)
                    @if($qs->status === 'confirmed')
                        <div class="detail-item">
                            <div>
                                <span style="font-weight: 700; color: var(--text-main);">[Jasa] {{ $qs->service->nama_layanan ?? 'Servis' }}</span>
                                @if($qs->catatan)
                                    <span style="font-size: 0.8rem; color: var(--text-dim); margin-left: 0.4rem;">({{ $qs->catatan }})</span>
                                @endif
                            </div>
                            <div style="font-weight: 700; color: var(--text-main);">
                                Rp {{ number_format($qs->biaya, 0, ',', '.') }}
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="detail-item">
                        <span style="font-weight: 700;">[Jasa] {{ $hist->service->nama_layanan ?? 'Servis Sepeda Motor' }}</span>
                        <span style="font-weight: 700;">Rp {{ number_format($hist->total_service_cost, 0, ',', '.') }}</span>
                    </div>
                @endforelse

                <!-- SPAREPART JIKA ADA TRANSAKSI -->
                @if($isPaid && $hist->transaction->details->isNotEmpty())
                    @foreach($hist->transaction->details as $item)
                        <div class="detail-item">
                            <div>
                                <span style="font-weight: 700; color: var(--text-main);">[Sparepart] {{ $item->sparepart->nama_barang ?? 'Suku Cadang' }}</span>
                                <span style="font-size: 0.82rem; color: var(--text-dim);">({{ $item->jumlah }} unit @ Rp {{ number_format($item->sparepart->harga_jual ?? 0, 0, ',', '.') }})</span>
                            </div>
                            <div style="font-weight: 700; color: var(--text-main);">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                @endif

                <!-- TOTAL PEMBAYARAN -->
                <div style="display: flex; justify-content: space-between; align-items: center; border-top: 2px solid var(--border-color); margin-top: 0.8rem; padding-top: 0.8rem;">
                    <div>
                        <strong style="font-size: 1rem; color: var(--text-main);">Total Biaya:</strong>
                        @if($isPaid)
                            <span style="font-size: 0.82rem; color: var(--text-dim); margin-left: 0.4rem;">(No. Nota: NOTA-{{ str_pad($hist->transaction->id, 5, '0', STR_PAD_LEFT) }})</span>
                        @endif
                    </div>
                    <div style="font-size: 1.25rem; font-weight: 900; color: var(--success);">
                        @if($isPaid)
                            Rp {{ number_format($hist->transaction->total_pembayaran, 0, ',', '.') }}
                        @else
                            Rp {{ number_format($hist->total_service_cost, 0, ',', '.') }}
                        @endif
                    </div>
                </div>

                @if($hist->catatan_servis)
                    <div style="margin-top: 0.8rem; padding-top: 0.6rem; border-top: 1px dashed var(--border-color); font-size: 0.85rem; color: var(--text-muted);">
                        <strong>Catatan Montir:</strong> {{ $hist->catatan_servis }}
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="card" style="text-align: center; padding: 3.5rem 1.5rem; color: var(--text-dim);">
            <div style="font-size: 3rem; margin-bottom: 0.8rem;">📜</div>
            <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--text-main);">Belum Ada Riwayat Servis yang Selesai</h3>
            <p style="font-size: 0.92rem; margin-top: 0.4rem; max-width: 480px; margin-left: auto; margin-right: auto;">
                Seluruh catatan servis sepeda motor Anda yang telah selesai dikerjakan montir dan lunas di kasir akan otomatis tersimpan di sini.
            </p>
            <div style="margin-top: 1.5rem;">
                <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-primary">
                    Lihat Status Antrean di Beranda
                </a>
            </div>
        </div>
    @endforelse

    <!-- PAGINATION -->
    @if($historyQueues->hasPages())
        <div style="margin-top: 2rem;">
            {{ $historyQueues->links() }}
        </div>
    @endif

@endsection
