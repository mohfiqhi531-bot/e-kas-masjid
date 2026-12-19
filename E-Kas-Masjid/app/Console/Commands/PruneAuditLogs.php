<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PruneAuditLogs extends Command
{
    protected $signature = 'audit:prune {--days= : Jumlah hari retensi (default dari config)}';

    protected $description = 'Hapus audit log yang lebih lama dari masa retensi';

    public function handle(): int
    {
        $days = (int) ($this->option('days') ?: config('security.audit.retention_days', 365));

        if ($days < 30) {
            $this->error('Retensi minimal 30 hari agar audit trail tetap berguna.');

            return self::FAILURE;
        }

        $cutoff = now()->subDays($days);

        // Model AuditLog memblokir delete; pruning retensi sengaja memakai
        // query builder agar kebijakan retensi tetap bisa dijalankan.
        $deleted = DB::table('audit_logs')
            ->where('created_at', '<', $cutoff)
            ->delete();

        $this->info("Pruning selesai: {$deleted} log lebih lama dari {$days} hari dihapus.");

        return self::SUCCESS;
    }
}
