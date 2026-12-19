<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'user_name',
        'activity',
        'event',
        'severity',
        'object_type',
        'object_id',
        'old_values',
        'new_values',
        'reason',
        'ip_address',
        'user_agent',
        'request_id',
        'route',
        'method',
        'status_code',
        'previous_hash',
        'hash',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'status_code' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (): void {
            throw new LogicException('Audit log bersifat permanen dan tidak dapat diubah.');
        });

        static::deleting(function (): void {
            throw new LogicException('Audit log bersifat permanen dan tidak dapat dihapus.');
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
