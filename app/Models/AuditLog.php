<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AuditLog extends Model
{
    public $timestamps = true;

    // Hanya created_at yang relevan — updated_at tidak dipakai
    const UPDATED_AT = null;

    protected $fillable = [
        'auditable_type',
        'auditable_id',
        'event',
        'old_values',
        'new_values',
        'user_id',
        'user_name',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
        ];
    }

    // Relationships

    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Helpers

    public function getEventLabelAttribute(): string
    {
        return match ($this->event) {
            'created'  => 'Dibuat',
            'updated'  => 'Diperbarui',
            'deleted'  => 'Dihapus',
            'restored' => 'Dipulihkan',
            default    => ucfirst($this->event),
        };
    }

    public function getEventColorAttribute(): string
    {
        return match ($this->event) {
            'created'  => 'green',
            'updated'  => 'blue',
            'deleted'  => 'red',
            'restored' => 'yellow',
            default    => 'gray',
        };
    }

    public function getModelLabelAttribute(): string
    {
        $map = [
            'App\\Models\\OutgoingTransaction' => 'Palet Keluar',
            'App\\Models\\ReturnTransaction'   => 'Palet Kembali',
            'App\\Models\\Customer'            => 'Customer',
            'App\\Models\\PalletType'          => 'Jenis Palet',
            'App\\Models\\User'                => 'User',
        ];

        return $map[$this->auditable_type] ?? class_basename($this->auditable_type);
    }

    /**
     * Hanya tampilkan field yang benar-benar berubah (bukan semua field).
     */
    public function getDiffAttribute(): array
    {
        if ($this->event !== 'updated' || ! $this->old_values || ! $this->new_values) {
            return [];
        }

        $diff = [];
        foreach ($this->new_values as $key => $newVal) {
            $oldVal = $this->old_values[$key] ?? null;
            if ($oldVal !== $newVal) {
                $diff[$key] = ['old' => $oldVal, 'new' => $newVal];
            }
        }

        return $diff;
    }
}
