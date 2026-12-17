<?php

namespace App\Models;

use App\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class OutgoingTransaction extends Model
{
    use HasFactory, SoftDeletes, HasAuditLog;

    protected $fillable = [
        'transaction_number',
        'transaction_date',
        'customer_id',
        'pallet_type_id',
        'quantity',
        'returned_quantity',
        'created_by',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'transaction_date' => 'date',
            'quantity'         => 'integer',
            'returned_quantity' => 'integer',
        ];
    }

    // Relationships

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function palletType(): BelongsTo
    {
        return $this->belongsTo(PalletType::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function returnTransactions(): HasMany
    {
        return $this->hasMany(ReturnTransaction::class);
    }

    // Scopes

    public function scopeOpen($query)
    {
        return $query->whereIn('status', ['open', 'partial']);
    }

    public function scopeForCustomer($query, int $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    // Helpers

    /**
     * Jumlah palet yang belum dikembalikan pada transaksi ini.
     */
    public function getOutstandingQuantityAttribute(): int
    {
        return $this->quantity - $this->returned_quantity;
    }

    /**
     * Apakah masih ada saldo yang bisa dikembalikan.
     */
    public function hasOutstanding(): bool
    {
        return $this->outstanding_quantity > 0;
    }

    /**
     * Perbarui status berdasarkan returned_quantity.
     */
    public function recalculateStatus(): void
    {
        if ($this->returned_quantity === 0) {
            $this->status = 'open';
        } elseif ($this->returned_quantity < $this->quantity) {
            $this->status = 'partial';
        } else {
            $this->status = 'closed';
        }
    }
}
