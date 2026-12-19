<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Services\AuditLogService;
use Illuminate\Console\Command;

class VerifyAuditChain extends Command
{
    protected $signature = 'audit:verify';

    protected $description = 'Verifikasi integritas hash chain pada audit trail';

    public function handle(AuditLogService $auditLogService): int
    {
        $logs = AuditLog::query()
            ->whereNotNull('hash')
            ->orderBy('id')
            ->get();

        if ($logs->isEmpty()) {
            $this->info('Belum ada audit log ber-hash untuk diverifikasi.');

            return self::SUCCESS;
        }

        $previousHash = null;
        $broken = 0;

        foreach ($logs as $log) {
            $payload = [
                'user_id' => $log->user_id,
                'user_name' => $log->user_name,
                'activity' => $log->activity,
                'event' => $log->event ?? $log->activity,
                'severity' => $log->severity,
                'object_type' => $log->object_type,
                'object_id' => $log->object_id,
                'old_values' => $log->old_values,
                'new_values' => $log->new_values,
                'reason' => $log->reason,
                'ip_address' => $log->ip_address,
                'user_agent' => $log->user_agent,
                'request_id' => $log->request_id,
                'route' => $log->route,
                'method' => $log->method,
                'status_code' => $log->status_code,
                'created_at' => $log->created_at?->format('Y-m-d H:i:s'),
                'previous_hash' => $log->previous_hash,
            ];

            $expected = $auditLogService->hashPayload($payload);

            if (! hash_equals($expected, (string) $log->hash)) {
                $broken++;
                $this->error("Hash tidak cocok pada log #{$log->id} ({$log->activity}).");
            }

            // Log pertama setelah pruning boleh memiliki previous_hash dari log
            // yang sudah dihapus; integritas antar-log tetap dicek mulai log kedua.
            if ($previousHash !== null && ! hash_equals($previousHash, (string) $log->previous_hash)) {
                $broken++;
                $this->error("Rantai hash terputus pada log #{$log->id} ({$log->activity}).");
            }

            $previousHash = (string) $log->hash;
        }

        if ($broken > 0) {
            $this->error("Verifikasi selesai: {$broken} masalah ditemukan.");

            return self::FAILURE;
        }

        $this->info("Verifikasi selesai: {$logs->count()} log valid.");

        return self::SUCCESS;
    }
}
