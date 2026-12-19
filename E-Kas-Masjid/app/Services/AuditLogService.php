<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuditLogService
{
    private const REDACTED = '[REDACTED]';

    public function log(
        string $activity,
        ?string $objectType = null,
        ?int $objectId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?string $reason = null,
        ?User $actor = null,
        ?string $event = null,
        string $severity = 'info',
        ?int $statusCode = null
    ): AuditLog {
        $user = $actor ?? Auth::user();
        $request = app()->bound('request') ? request() : null;
        $createdAt = now();

        $oldValues = $this->redact($oldValues);
        $newValues = $this->redact($newValues);

        $previousHash = AuditLog::query()
            ->whereNotNull('hash')
            ->orderByDesc('id')
            ->value('hash') ?? str_repeat('0', 64);

        $payload = [
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'System',
            'activity' => $activity,
            'event' => $event ?? $activity,
            'severity' => $severity,
            'object_type' => $objectType,
            'object_id' => $objectId,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'reason' => $reason,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'request_id' => $request?->attributes->get('request_id'),
            'route' => $request?->route()?->getName(),
            'method' => $request?->method(),
            'status_code' => $statusCode,
            'created_at' => $createdAt->format('Y-m-d H:i:s'),
            'previous_hash' => $previousHash,
        ];

        $hash = $this->hashPayload($payload);

        return AuditLog::query()->create([
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'System',
            'activity' => $activity,
            'event' => $event ?? $activity,
            'severity' => $severity,
            'object_type' => $objectType,
            'object_id' => $objectId,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'reason' => $reason,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'request_id' => $request?->attributes->get('request_id'),
            'route' => $request?->route()?->getName(),
            'method' => $request?->method(),
            'status_code' => $statusCode,
            'previous_hash' => $previousHash,
            'hash' => $hash,
            'created_at' => $createdAt,
        ]);
    }

    /**
     * Helper untuk event keamanan.
     */
    public function security(
        string $activity,
        array $newValues = [],
        string $severity = 'info',
        ?User $actor = null
    ): AuditLog {
        return $this->log(
            activity: $activity,
            event: $activity,
            severity: $severity,
            newValues: $newValues,
            actor: $actor
        );
    }

    /**
     * Hitung ulang hash dari payload kanonik.
     *
     * @param  array<string, mixed>  $payload
     */
    public function hashPayload(array $payload): string
    {
        $json = json_encode(
            $payload,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
        );

        return hash_hmac('sha256', (string) $json, (string) config('app.key'));
    }

    /**
     * Redaksi nilai sensitif sebelum disimpan.
     *
     * @param  array<string, mixed>|null  $values
     * @return array<string, mixed>|null
     */
    private function redact(?array $values): ?array
    {
        if ($values === null) {
            return null;
        }

        $result = [];

        foreach ($values as $key => $value) {
            if (preg_match('/password|token|secret|recovery|authorization|cookie/i', (string) $key)) {
                $result[$key] = self::REDACTED;

                continue;
            }

            if (is_array($value)) {
                $result[$key] = $this->redact($value);

                continue;
            }

            $result[$key] = $value;
        }

        return $result;
    }
}
