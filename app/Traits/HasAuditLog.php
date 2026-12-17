<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasAuditLog
{
    /**
     * Daftarkan event listener saat model di-boot.
     */
    public static function bootHasAuditLog(): void
    {
        static::created(fn ($model) => static::writeAudit($model, 'created', [], $model->getAttributes()));

        static::updated(function ($model) {
            $old = $model->getOriginal();
            $new = $model->getChanges();

            // Jangan catat jika hanya updated_at yang berubah
            $meaningful = array_diff_key($new, ['updated_at' => true]);
            if (empty($meaningful)) {
                return;
            }

            static::writeAudit($model, 'updated', $old, $new);
        });

        static::deleted(fn ($model) => static::writeAudit($model, 'deleted', $model->getAttributes(), []));

        // SoftDelete restored
        if (in_array(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses_recursive(static::class))) {
            static::restored(fn ($model) => static::writeAudit($model, 'restored', [], $model->getAttributes()));
        }
    }

    private static function writeAudit($model, string $event, array $old, array $new): void
    {
        // Kolom yang tidak perlu dicatat
        $hidden = array_merge(
            $model->getHidden(),
            ['password', 'remember_token', 'updated_at']
        );

        $filterFn = fn (array $data) => array_diff_key($data, array_flip($hidden));

        AuditLog::create([
            'auditable_type' => get_class($model),
            'auditable_id'   => $model->getKey(),
            'event'          => $event,
            'old_values'     => $old ? $filterFn($old) : null,
            'new_values'     => $new ? $filterFn($new) : null,
            'user_id'        => auth()->id(),
            'user_name'      => auth()->user()?->name,
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
        ]);
    }

    public function auditLogs(): MorphMany
    {
        return $this->morphMany(AuditLog::class, 'auditable');
    }
}
