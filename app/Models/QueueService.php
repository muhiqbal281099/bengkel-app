<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QueueService extends Model
{
    use HasFactory;

    protected $fillable = [
        'queue_id',
        'service_id',
        'biaya',
        'status',
        'catatan',
        'added_by',
    ];

    protected $casts = [
        'biaya' => 'decimal:2',
    ];

    public function queue(): BelongsTo
    {
        return $this->belongsTo(Queue::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
