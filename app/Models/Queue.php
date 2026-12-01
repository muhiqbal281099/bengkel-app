<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Queue extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_antrean',
        'kendaraan_id',
        'service_id',
        'montor_id',
        'status',
        'catatan_servis',
    ];

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function queueServices(): HasMany
    {
        return $this->hasMany(QueueService::class);
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'queue_services')
            ->withPivot(['id', 'biaya', 'status', 'catatan', 'added_by'])
            ->withTimestamps();
    }

    public function montor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'montor_id');
    }

    public function montir(): BelongsTo
    {
        return $this->montor();
    }

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class);
    }

    /**
     * Menghitung total biaya jasa dari seluruh layanan yang telah dikonfirmasi.
     */
    public function getTotalServiceCostAttribute(): float
    {
        if ($this->relationLoaded('queueServices')) {
            $confirmed = $this->queueServices->where('status', 'confirmed');
            if ($confirmed->isNotEmpty()) {
                return (float) $confirmed->sum('biaya');
            }
        } else {
            $sum = (float) $this->queueServices()->where('status', 'confirmed')->sum('biaya');
            if ($sum > 0) {
                return $sum;
            }
        }

        return (float) ($this->service->biaya ?? 0);
    }

    /**
     * Mendapatkan daftar nama layanan yang telah dikonfirmasi (dipisahkan koma).
     */
    public function getServiceNamesAttribute(): string
    {
        if ($this->relationLoaded('queueServices')) {
            $confirmed = $this->queueServices->where('status', 'confirmed');
            if ($confirmed->isNotEmpty()) {
                $names = $confirmed->map(fn ($qs) => $qs->service->nama_layanan ?? '')->filter()->implode(', ');
                if (! empty($names)) {
                    return $names;
                }
            }
        } else {
            $confirmed = $this->queueServices()->with('service')->where('status', 'confirmed')->get();
            if ($confirmed->isNotEmpty()) {
                $names = $confirmed->map(fn ($qs) => $qs->service->nama_layanan ?? '')->filter()->implode(', ');
                if (! empty($names)) {
                    return $names;
                }
            }
        }

        return $this->service->nama_layanan ?? 'Servis Umum';
    }

    /**
     * Mendapatkan jumlah layanan tambahan yang masih pending konfirmasi pelanggan.
     */
    public function getPendingServicesCountAttribute(): int
    {
        if ($this->relationLoaded('queueServices')) {
            return $this->queueServices->where('status', 'pending')->count();
        }

        return $this->queueServices()->where('status', 'pending')->count();
    }
}
