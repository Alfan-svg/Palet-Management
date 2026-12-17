<?php

namespace App\Models;

use App\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReturnTransaction extends Model
{
    use HasFactory, SoftDeletes, HasAuditLog;

    protected $fillable = [
        'return_number',
        'return_date',
        'customer_id',
        'outgoing_transaction_id',
        'pallet_type_id',
        'quantity',
        'condition',
        'created_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'return_date' => 'date',
            'quantity'    => 'integer',
        ];
    }

    // Relationships

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function outgoingTransaction(): BelongsTo
    {
        return $this->belongsTo(OutgoingTransaction::class);
    }

    public function palletType(): BelongsTo
    {
        return $this->belongsTo(PalletType::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Helpers

    public function getConditionLabelAttribute(): string
    {
        return match ($this->condition) {
            'good'    => 'Baik',
            'damaged' => 'Rusak',
            'lost'    => 'Hilang',
            default   => ucfirst($this->condition),
        };
    }

    public function getConditionColorAttribute(): string
    {
        return match ($this->condition) {
            'good'    => 'green',
            'damaged' => 'yellow',
            'lost'    => 'red',
            default   => 'gray',
        };
    }

    /**
     * Palet hilang tidak dihitung sebagai pengembalian fisik (BR-008).
     */
    public function isPhysicalReturn(): bool
    {
        return $this->condition !== 'lost';
    }
}
