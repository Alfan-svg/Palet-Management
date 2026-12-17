<?php

namespace App\Models;

use App\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes, HasAuditLog;

    protected $fillable = [
        'code',
        'name',
        'address',
        'phone',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'string',
        ];
    }

    // Relationships

    public function outgoingTransactions(): HasMany
    {
        return $this->hasMany(OutgoingTransaction::class);
    }

    public function returnTransactions(): HasMany
    {
        return $this->hasMany(ReturnTransaction::class);
    }

    // Scopes

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // Helpers

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Total palet yang keluar ke customer ini (semua waktu).
     */
    public function getTotalOutgoingAttribute(): int
    {
        return (int) $this->outgoingTransactions()->sum('quantity');
    }

    /**
     * Total palet yang sudah dikembalikan oleh customer ini.
     */
    public function getTotalReturnedAttribute(): int
    {
        return (int) $this->outgoingTransactions()->sum('returned_quantity');
    }

    /**
     * Saldo palet yang masih di tangan customer.
     */
    public function getTotalOutstandingAttribute(): int
    {
        return $this->total_outgoing - $this->total_returned;
    }
}
