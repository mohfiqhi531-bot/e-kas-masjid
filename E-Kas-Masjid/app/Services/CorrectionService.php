<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\TransactionCorrection;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CorrectionService
{
    public function __construct(
        private readonly AuditLogService $auditLogService
    ) {}

    public function requestCorrection(
        Transaction $transaction,
        User $bendahara,
        array $newData,
        string $reason
    ): TransactionCorrection {
        return DB::transaction(function () use ($transaction, $bendahara, $newData, $reason): TransactionCorrection {
            $locked = Transaction::query()->lockForUpdate()->findOrFail($transaction->id);

            if (! $locked->isApproved()) {
                throw ValidationException::withMessages([
                    'transaction' => 'Pengajuan koreksi hanya dapat dilakukan pada transaksi berstatus Approved.',
                ]);
            }

            if ($locked->pendingCorrections()->exists()) {
                throw ValidationException::withMessages([
                    'transaction' => 'Transaksi ini sudah memiliki pengajuan koreksi yang menunggu persetujuan.',
                ]);
            }

            $oldValues = [
                'category_id' => $locked->category_id,
                'amount' => $locked->amount,
                'transaction_date' => $locked->transaction_date->toDateString(),
                'description' => $locked->description,
            ];

            $newValues = [
                'category_id' => (int) $newData['category_id'],
                'amount' => number_format((float) $newData['amount'], 2, '.', ''),
                'transaction_date' => $newData['transaction_date'],
                'description' => $newData['description'],
            ];

            $correction = TransactionCorrection::query()->create([
                'transaction_id' => $locked->id,
                'requested_by' => $bendahara->id,
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'reason' => $reason,
                'status' => TransactionCorrection::STATUS_PENDING,
            ]);

            $this->auditLogService->log(
                activity: 'correction.requested',
                objectType: TransactionCorrection::class,
                objectId: $correction->id,
                oldValues: $oldValues,
                newValues: $newValues,
                reason: $reason,
                actor: $bendahara
            );

            return $correction;
        });
    }

    public function approveCorrection(
        TransactionCorrection $correction,
        User $admin,
        ?string $reviewNotes = null
    ): TransactionCorrection {
        return DB::transaction(function () use ($correction, $admin, $reviewNotes): TransactionCorrection {
            $lockedCorrection = TransactionCorrection::query()
                ->lockForUpdate()
                ->findOrFail($correction->id);

            if (! $lockedCorrection->isPending()) {
                throw ValidationException::withMessages([
                    'correction' => 'Pengajuan koreksi ini sudah diproses sebelumnya.',
                ]);
            }

            $lockedTransaction = Transaction::query()
                ->lockForUpdate()
                ->findOrFail($lockedCorrection->transaction_id);

            $newValues = $lockedCorrection->new_values;
            $oldValues = [
                'category_id' => $lockedTransaction->category_id,
                'amount' => $lockedTransaction->amount,
                'transaction_date' => $lockedTransaction->transaction_date->toDateString(),
                'description' => $lockedTransaction->description,
            ];

            $lockedTransaction->update([
                'category_id' => $newValues['category_id'],
                'amount' => $newValues['amount'],
                'transaction_date' => $newValues['transaction_date'],
                'description' => $newValues['description'],
            ]);

            $lockedCorrection->update([
                'status' => TransactionCorrection::STATUS_APPROVED,
                'reviewed_by' => $admin->id,
                'review_notes' => $reviewNotes,
                'reviewed_at' => now(),
            ]);

            $this->auditLogService->log(
                activity: 'correction.approved',
                objectType: Transaction::class,
                objectId: $lockedTransaction->id,
                oldValues: $oldValues,
                newValues: array_merge($newValues, [
                    'correction_id' => $lockedCorrection->id,
                    'requested_by' => $lockedCorrection->requested_by,
                    'approved_by' => $admin->id,
                ]),
                reason: $lockedCorrection->reason . ($reviewNotes ? " | Catatan Admin: {$reviewNotes}" : ''),
                actor: $admin
            );

            return $lockedCorrection->fresh();
        });
    }

    public function rejectCorrection(
        TransactionCorrection $correction,
        User $admin,
        string $reviewNotes
    ): TransactionCorrection {
        return DB::transaction(function () use ($correction, $admin, $reviewNotes): TransactionCorrection {
            $lockedCorrection = TransactionCorrection::query()
                ->lockForUpdate()
                ->findOrFail($correction->id);

            if (! $lockedCorrection->isPending()) {
                throw ValidationException::withMessages([
                    'correction' => 'Pengajuan koreksi ini sudah diproses sebelumnya.',
                ]);
            }

            $lockedCorrection->update([
                'status' => TransactionCorrection::STATUS_REJECTED,
                'reviewed_by' => $admin->id,
                'review_notes' => $reviewNotes,
                'reviewed_at' => now(),
            ]);

            $this->auditLogService->log(
                activity: 'correction.rejected',
                objectType: TransactionCorrection::class,
                objectId: $lockedCorrection->id,
                oldValues: ['status' => TransactionCorrection::STATUS_PENDING],
                newValues: ['status' => TransactionCorrection::STATUS_REJECTED, 'reviewed_by' => $admin->id],
                reason: $reviewNotes,
                actor: $admin
            );

            return $lockedCorrection->fresh();
        });
    }
}
