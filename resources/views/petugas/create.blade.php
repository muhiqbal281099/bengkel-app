@extends('layouts.petugas')

@section('title', 'Daftarkan Kendaraan')

@section('styles')
<style>
    .tab-switcher {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
        background: var(--surface-secondary);
        padding: 0.35rem;
        border-radius: 12px;
        width: fit-content;
    }

    .tab-btn {
        padding: 0.55rem 1.25rem;
        border-radius: 9px;
        border: none;
        font-size: 0.92rem;
        font-weight: 700;
        cursor: pointer;
        background: transparent;
        color: var(--text-muted);
        transition: all 0.2s ease;
    }

    .tab-btn.active {
        background: var(--surface);
        color: var(--accent);
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    .tab-panel { display: none; }
    .tab-panel.active { display: block; }

    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

    @media (max-width: 600px) { .form-row { grid-template-columns: 1fr; } }

    .hint { font-size: 0.8rem; color: var(--text-dim); margin-top: 0.3rem; }
</style>
@endsection

@section('content')
<div class="page-header">
    <div class="page-title">
        <h2>Daftarkan Sepeda Motor ke Antrean</h2>
        <p>Pilih sepeda motor yang sudah terdaftar, atau daftarkan unit baru.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('petugas.dashboard') }}" class="btn btn-secondary">&larr; Kembali</a>
    </div>
</div>

<div class="card">
    <!-- TAB SWITCHER -->
    <div class="tab-switcher">
        <button type="button" class="tab-btn active" id="tab-existing-btn" onclick="switchTab('existing')">
            Cari Motor Terdaftar
        </button>
        <button type="button" class="tab-btn" id="tab-new-btn" onclick="switchTab('new')">
            Sepeda Motor Baru / Walk-in
        </button>
    </div>

    <form id="form-antrean" method="POST" action="{{ route('petugas.antrean.store') }}">
        @csrf
        <input type="hidden" name="mode" id="input-mode" value="existing">

        <!-- PANEL: KENDARAAN TERDAFTAR -->
        <div class="tab-panel active" id="panel-existing">
            <div class="form-group">
                <label for="kendaraan_id" class="form-label">Pilih Sepeda Motor *</label>
                <select name="kendaraan_id" id="kendaraan_id"
                        class="form-control {{ $errors->has('kendaraan_id') ? 'is-invalid' : '' }}">
                    <option value="">-- Pilih sepeda motor yang terdaftar --</option>
                    @foreach($kendaraans as $kendaraan)
                        <option value="{{ $kendaraan->id }}" {{ old('kendaraan_id') == $kendaraan->id ? 'selected' : '' }}>
                            {{ $kendaraan->no_polisi }} — {{ $kendaraan->merk }} {{ $kendaraan->model }}
                            ({{ $kendaraan->user->name ?? 'Walk-in' }})
                        </option>
                    @endforeach
                </select>
                @error('kendaraan_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- PANEL: KENDARAAN BARU -->
        <div class="tab-panel" id="panel-new">
            <div class="form-row">
                <div class="form-group">
                    <label for="pelanggan_nama" class="form-label">Nama Pelanggan *</label>
                    <input type="text" name="pelanggan_nama" id="pelanggan_nama"
                           class="form-control {{ $errors->has('pelanggan_nama') ? 'is-invalid' : '' }}"
                           value="{{ old('pelanggan_nama') }}" placeholder="Contoh: Budi Santoso">
                    @error('pelanggan_nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="no_polisi" class="form-label">Nomor Polisi *</label>
                    <input type="text" name="no_polisi" id="no_polisi"
                           class="form-control {{ $errors->has('no_polisi') ? 'is-invalid' : '' }}"
                           value="{{ old('no_polisi') }}" placeholder="Contoh: B 1234 ABC" style="text-transform: uppercase;">
                    @error('no_polisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="merk" class="form-label">Merek Motor *</label>
                    <input type="text" name="merk" id="merk"
                           class="form-control {{ $errors->has('merk') ? 'is-invalid' : '' }}"
                           value="{{ old('merk') }}" placeholder="Contoh: Honda, Yamaha, Suzuki">
                    @error('merk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="model_kendaraan" class="form-label">Model Motor *</label>
                    <input type="text" name="model_kendaraan" id="model_kendaraan"
                           class="form-control {{ $errors->has('model_kendaraan') ? 'is-invalid' : '' }}"
                           value="{{ old('model_kendaraan') }}" placeholder="Contoh: Vario 160 CBS">
                    @error('model_kendaraan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="form-group" style="max-width: 200px;">
                <label for="tahun" class="form-label">Tahun Motor *</label>
                <input type="number" name="tahun" id="tahun"
                       class="form-control {{ $errors->has('tahun') ? 'is-invalid' : '' }}"
                       value="{{ old('tahun', date('Y')) }}" min="1970" max="{{ date('Y') }}">
                @error('tahun')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- SERVIS & MEKANIK (selalu tampil) -->
        <hr style="border: none; border-top: 1.5px solid var(--border-color); margin: 1.5rem 0;">

        <div class="form-group">
            <label class="form-label" style="display: flex; justify-content: space-between; align-items: center;">
                <span>Jenis Layanan Servis * <span style="font-size: 0.82rem; font-weight: normal; color: var(--text-dim);">(Dapat memilih lebih dari 1 layanan)</span></span>
                <span id="serviceCountBadge" style="font-size: 0.8rem; background: var(--accent-light); color: var(--accent); padding: 0.2rem 0.6rem; border-radius: 99px; font-weight: 700;">0 Layanan Dipilih</span>
            </label>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 0.85rem; margin-top: 0.6rem;">
                @foreach($services as $service)
                    @php
                        $isSelected = (is_array(old('service_ids')) && in_array($service->id, old('service_ids'))) || old('service_id') == $service->id;
                    @endphp
                    <label class="service-card-label" style="display: flex; align-items: flex-start; gap: 0.8rem; padding: 0.9rem 1.1rem; border: 1.5px solid {{ $isSelected ? 'var(--accent)' : 'var(--border-color)' }}; border-radius: 12px; background: {{ $isSelected ? 'var(--accent-light)' : 'var(--surface-secondary)' }}; cursor: pointer; transition: all 0.2s ease;">
                        <input type="checkbox" name="service_ids[]" value="{{ $service->id }}"
                               data-biaya="{{ $service->biaya }}"
                               data-nama="{{ $service->nama_layanan }}"
                               class="service-checkbox-item"
                               {{ $isSelected ? 'checked' : '' }}
                               style="margin-top: 0.25rem; width: 18px; height: 18px; accent-color: var(--accent); cursor: pointer;"
                               onchange="onServiceSelectionChange(this)">
                        <div style="flex: 1;">
                            <div style="font-weight: 700; color: var(--text-main); font-size: 0.95rem;">
                                {{ $service->nama_layanan }}
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.35rem; font-size: 0.85rem;">
                                <span style="color: var(--accent); font-weight: 800;">Rp {{ number_format($service->biaya, 0, ',', '.') }}</span>
                                <span style="color: var(--text-dim); font-size: 0.8rem;">± {{ $service->durasi_estimasi }} menit</span>
                            </div>
                        </div>
                    </label>
                @endforeach
            </div>

            @error('service_ids')
                <div class="invalid-feedback" style="display: block; margin-top: 0.6rem;">{{ $message }}</div>
            @enderror

            <!-- ESTIMASI TOTAL JASA -->
            <div style="margin-top: 0.8rem; padding: 0.8rem 1.2rem; background: var(--surface-secondary); border-radius: 10px; border-left: 4px solid var(--accent); display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 0.88rem; color: var(--text-muted); font-weight: 600;">Total Estimasi Biaya Jasa:</span>
                <span id="totalBiayaJasaText" style="font-size: 1.15rem; font-weight: 900; color: var(--accent);">Rp 0</span>
            </div>
        </div>

        <div class="form-group" style="margin-top: 1rem;">
            <label for="montor_id" class="form-label">Penugasan Mekanik</label>
            <select name="montor_id" id="montor_id" class="form-control">
                <option value="">-- Belum ditugaskan (Bisa ditugaskan nanti setelah pengecekan awal) --</option>
                @foreach($montirs as $montir)
                    <option value="{{ $montir->id }}" {{ old('montor_id') == $montir->id ? 'selected' : '' }}>
                        {{ $montir->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="catatan_servis" class="form-label">Keluhan / Catatan Servis</label>
            <textarea name="catatan_servis" id="catatan_servis" class="form-control" rows="3"
                      placeholder="Contoh: Pelanggan mengeluhkan suara mesin kasar dan tarikan berat saat akselerasi...">{{ old('catatan_servis') }}</textarea>
        </div>

        <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 0.5rem;">
            <a href="{{ route('petugas.dashboard') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-accent" id="btn-submit-antrean">
                Daftarkan ke Antrean
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    // Restore tab state jika ada validation error
    @if(old('mode') === 'new')
        switchTab('new');
    @endif

    function switchTab(tab) {
        document.getElementById('input-mode').value = tab;

        document.getElementById('tab-existing-btn').classList.toggle('active', tab === 'existing');
        document.getElementById('tab-new-btn').classList.toggle('active', tab === 'new');
        document.getElementById('panel-existing').classList.toggle('active', tab === 'existing');
        document.getElementById('panel-new').classList.toggle('active', tab === 'new');
    }

    // Auto uppercase nomor polisi
    const nopol = document.getElementById('no_polisi');
    if (nopol) {
        nopol.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    }

    function onServiceSelectionChange(input) {
        const card = input.closest('.service-card-label');
        if (input.checked) {
            card.style.borderColor = 'var(--accent)';
            card.style.background = 'var(--accent-light)';
        } else {
            card.style.borderColor = 'var(--border-color)';
            card.style.background = 'var(--surface-secondary)';
        }
        recalculateServiceSummary();
    }

    function recalculateServiceSummary() {
        const checkboxes = document.querySelectorAll('.service-checkbox-item:checked');
        let total = 0;
        checkboxes.forEach(cb => {
            total += parseFloat(cb.dataset.biaya || 0);
        });
        const count = checkboxes.length;
        const countBadge = document.getElementById('serviceCountBadge');
        const totalText = document.getElementById('totalBiayaJasaText');
        if (countBadge) countBadge.textContent = count + ' Layanan Dipilih';
        if (totalText) totalText.textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    document.addEventListener('DOMContentLoaded', recalculateServiceSummary);
</script>
@endsection
