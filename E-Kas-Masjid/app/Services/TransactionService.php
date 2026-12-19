<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TransactionService
{
    public function __construct(
        private readonly AuditLogService $auditLogService
    ) {}

    public function generateTransactionCode(string $type): string
    {
        $prefix = $type === Transaction::TYPE_PEMASUKAN ? 'KM-IN' : 'KM-OUT';
        $datePart = now()->format('Ymd');
        $pattern = "{$prefix}-{$datePart}-%";

        $lastCode = Transaction::withTrashed()
            ->where('transaction_code', 'like', $pattern)
            ->orderByDesc('id')
            ->value('transaction_code');

        $nextNumber = 1;
        if ($lastCode) {
            $parts = explode('-', $lastCode);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return sprintf('%s-%s-%04d', $prefix, $datePart, $nextNumber);
    }

    /**
     * Simpan file bukti transaksi ke storage private dengan nama acak (UUID).
     *
     * Validasi di sini adalah lapisan pertahanan kedua: ekstensi diturunkan
     * dari MIME server-side, bukan dari nama file kiriman browser.
     */
    public function storeProofFile(UploadedFile $file): array
    {
        if (! $file->isValid()) {
            throw ValidationException::withMessages([
                'proof' => 'Upload bukti transaksi gagal. Silakan coba lagi.',
            ]);
        }

        $maxKb = (int) config('security.uploads.max_kb', 2048);

        if ($file->getSize() > $maxKb * 1024) {
            throw ValidationException::withMessages([
                'proof' => "Ukuran file bukti transaksi maksimal {$maxKb} KB.",
            ]);
        }

        $mimeType = (string) $file->getMimeType();
        $allowedMimes = (array) config('security.uploads.allowed_mimes', [
            'image/jpeg',
            'image/png',
            'application/pdf',
        ]);

        if (! in_array($mimeType, $allowedMimes, true)) {
            throw ValidationException::withMessages([
                'proof' => 'Tipe file bukti transaksi tidak diizinkan.',
            ]);
        }

        $extensionMap = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'application/pdf' => 'pdf',
        ];

        $extension = $extensionMap[$mimeType] ?? null;

        if ($extension === null) {
            throw ValidationException::withMessages([
                'proof' => 'Ekstensi file bukti transaksi tidak dapat ditentukan.',
            ]);
        }

        if (in_array($mimeType, ['image/jpeg', 'image/png'], true)) {
            $imageInfo = @getimagesize($file->getRealPath());
            $maxDimension = (int) config('security.uploads.max_image_dimension', 4000);

            if ($imageInfo === false) {
                throw ValidationException::withMessages([
                    'proof' => 'File gambar bukti transaksi rusak atau tidak valid.',
                ]);
            }

            if ((int) $imageInfo[0] > $maxDimension || (int) $imageInfo[1] > $maxDimension) {
                throw ValidationException::withMessages([
                    'proof' => "Dimensi gambar maksimal {$maxDimension} x {$maxDimension} piksel.",
                ]);
            }
        }

        if ($mimeType === 'application/pdf') {
            $handle = fopen($file->getRealPath(), 'rb');
            $header = $handle ? (string) fread($handle, 5) : '';

            if ($handle) {
                fclose($handle);
            }

            if ($header !== '%PDF-') {
                throw ValidationException::withMessages([
                    'proof' => 'File PDF bukti transaksi tidak valid.',
                ]);
            }
        }

        $originalName = basename((string) $file->getClientOriginalName());
        $originalName = preg_replace('/[\x00-\x1F\x7F]/u', '', $originalName) ?: 'bukti.'.$extension;
        $originalName = mb_substr($originalName, 0, 255);

        $randomName = Str::uuid()->toString().'.'.$extension;
        $directory = 'transaction-proofs/'.now()->format('Y/m');
        $path = $file->storeAs($directory, $randomName, 'local');

        if (! is_string($path) || $path === '') {
            throw ValidationException::withMessages([
                'proof' => 'Gagal menyimpan file bukti transaksi.',
            ]);
        }

        return [
            'proof_path' => $path,
            'proof_original_name' => $originalName,
            'proof_mime_type' => $mimeType,
        ];
    }

    public function createTransaction(array $data, User $actor, ?UploadedFile $proof = null): Transaction
    {
        return DB::transaction(function () use ($data, $actor, $proof): Transaction {
            $proofMeta = $proof ? $this->storeProofFile($proof) : [];

            $transaction = Transaction::query()->create([
                'transaction_code' => $this->generateTransactionCode($data['type']),
                'type' => $data['type'],
                'category_id' => $data['category_id'],
                'amount' => number_format((float) $data['amount'], 2, '.', ''),
                'transaction_date' => $data['transaction_date'],
                'description' => $data['description'],
                'proof_path' => $proofMeta['proof_path'] ?? null,
                'proof_original_name' => $proofMeta['proof_original_name'] ?? null,
                'proof_mime_type' => $proofMeta['proof_mime_type'] ?? null,
                'is_proof_public' => (bool) ($data['is_proof_public'] ?? false),
                'is_published' => (bool) ($data['is_published'] ?? true),
                // Selalu dipaksa pending di server, tidak pernah percaya input browser
                'status' => Transaction::STATUS_PENDING,
                'created_by' => $actor->id,
            ]);

            $this->auditLogService->log(
                activity: 'transaction.created',
                objectType: Transaction::class,
                objectId: $transaction->id,
                oldValues: null,
                newValues: [
                    'transaction_code' => $transaction->transaction_code,
                    'type' => $transaction->type,
                    'category_id' => $transaction->category_id,
                    'amount' => $transaction->amount,
                    'transaction_date' => $transaction->transaction_date->toDateString(),
                    'status' => $transaction->status,
                ],
                actor: $actor
            );

            return $transaction;
        });
    }

    public function updatePendingTransaction(
        Transaction $transaction,
        array $data,
        User $actor,
        ?UploadedFile $proof = null
    ): Transaction {
        return DB::transaction(function () use ($transaction, $data, $actor, $proof): Transaction {
            $locked = Transaction::query()->lockForUpdate()->findOrFail($transaction->id);

            if (! $locked->isPending()) {
                throw ValidationException::withMessages([
                    'transaction' => 'Transaksi yang sudah disetujui atau ditolak tidak dapat diubah langsung. Gunakan mekanisme koreksi untuk transaksi yang sudah disetujui.',
                ]);
            }

            $oldValues = [
                'type' => $locked->type,
                'category_id' => $locked->category_id,
                'amount' => $locked->amount,
                'transaction_date' => $locked->transaction_date->toDateString(),
                'description' => $locked->description,
                'is_proof_public' => $locked->is_proof_public,
                'is_published' => $locked->is_published,
            ];

            $updateData = [
                'type' => $data['type'],
                'category_id' => $data['category_id'],
                'amount' => number_format((float) $data['amount'], 2, '.', ''),
                'transaction_date' => $data['transaction_date'],
                'description' => $data['description'],
                'is_proof_public' => (bool) ($data['is_proof_public'] ?? false),
                'is_published' => (bool) ($data['is_published'] ?? true),
            ];

            if ($proof) {
                if ($locked->proof_path && Storage::disk('local')->exists($locked->proof_path)) {
                    Storage::disk('local')->delete($locked->proof_path);
                }
                $updateData = array_merge($updateData, $this->storeProofFile($proof));
            }

            $locked->update($updateData);

            $this->auditLogService->log(
                activity: 'transaction.updated',
                objectType: Transaction::class,
                objectId: $locked->id,
                oldValues: $oldValues,
                newValues: [
                    'type' => $locked->type,
                    'category_id' => $locked->category_id,
                    'amount' => $locked->amount,
                    'transaction_date' => $locked->transaction_date->toDateString(),
                    'description' => $locked->description,
                    'is_proof_public' => $locked->is_proof_public,
                    'is_published' => $locked->is_published,
                ],
                actor: $actor
            );

            return $locked->fresh();
        });
    }

    public function approveTransaction(Transaction $transaction, User $admin): Transaction
    {
        return DB::transaction(function () use ($transaction, $admin): Transaction {
            $locked = Transaction::query()->lockForUpdate()->findOrFail($transaction->id);

            if (! $locked->isPending()) {
                throw ValidationException::withMessages([
                    'status' => 'Hanya transaksi berstatus Pending yang dapat disetujui.',
                ]);
            }

            $oldValues = ['status' => $locked->status];

            $locked->update([
                'status' => Transaction::STATUS_APPROVED,
                'approved_by' => $admin->id,
                'approved_at' => now(),
                'rejection_reason' => null,
            ]);

            $this->auditLogService->log(
                activity: 'transaction.approved',
                objectType: Transaction::class,
                objectId: $locked->id,
                oldValues: $oldValues,
                newValues: [
                    'status' => Transaction::STATUS_APPROVED,
                    'approved_by' => $admin->id,
                    'amount' => $locked->amount,
                ],
                actor: $admin
            );

            return $locked->fresh();
        });
    }

    public function rejectTransaction(Transaction $transaction, User $admin, string $reason): Transaction
    {
        return DB::transaction(function () use ($transaction, $admin, $reason): Transaction {
            $locked = Transaction::query()->lockForUpdate()->findOrFail($transaction->id);

            if (! $locked->isPending()) {
                throw ValidationException::withMessages([
                    'status' => 'Hanya transaksi berstatus Pending yang dapat ditolak.',
                ]);
            }

            $oldValues = ['status' => $locked->status];

            $locked->update([
                'status' => Transaction::STATUS_REJECTED,
                'approved_by' => $admin->id,
                'approved_at' => now(),
                'rejection_reason' => $reason,
            ]);

            $this->auditLogService->log(
                activity: 'transaction.rejected',
                objectType: Transaction::class,
                objectId: $locked->id,
                oldValues: $oldValues,
                newValues: [
                    'status' => Transaction::STATUS_REJECTED,
                    'approved_by' => $admin->id,
                ],
                reason: $reason,
                actor: $admin
            );

            return $locked->fresh();
        });
    }

    public function softDeleteTransaction(Transaction $transaction, User $admin, string $reason): void
    {
        DB::transaction(function () use ($transaction, $admin, $reason): void {
            $locked = Transaction::query()->lockForUpdate()->findOrFail($transaction->id);

            if ($locked->pendingCorrections()->exists()) {
                throw ValidationException::withMessages([
                    'transaction' => 'Transaksi yang memiliki pengajuan koreksi pending tidak boleh dihapus sampai permintaan koreksi diselesaikan.',
                ]);
            }

            $oldValues = [
                'transaction_code' => $locked->transaction_code,
                'status' => $locked->status,
                'amount' => $locked->amount,
                'deleted_at' => null,
            ];

            $locked->update([
                'deleted_by' => $admin->id,
                'deletion_reason' => $reason,
            ]);
            $locked->delete();

            $this->auditLogService->log(
                activity: 'transaction.deleted',
                objectType: Transaction::class,
                objectId: $locked->id,
                oldValues: $oldValues,
                newValues: ['deleted_by' => $admin->id, 'deleted_at' => now()->toDateTimeString()],
                reason: $reason,
                actor: $admin
            );
        });
    }

    public function restoreTransaction(int $transactionId, User $admin, ?string $reason = null): Transaction
    {
        return DB::transaction(function () use ($transactionId, $admin, $reason): Transaction {
            $locked = Transaction::withTrashed()->lockForUpdate()->findOrFail($transactionId);

            if (! $locked->trashed()) {
                throw ValidationException::withMessages([
                    'transaction' => 'Transaksi ini tidak berada dalam status terhapus.',
                ]);
            }

            $oldValues = [
                'deleted_at' => $locked->deleted_at?->toDateTimeString(),
                'deleted_by' => $locked->deleted_by,
                'deletion_reason' => $locked->deletion_reason,
            ];

            $locked->restore();
            $locked->update([
                'deleted_by' => null,
                'deletion_reason' => null,
            ]);

            $this->auditLogService->log(
                activity: 'transaction.restored',
                objectType: Transaction::class,
                objectId: $locked->id,
                oldValues: $oldValues,
                newValues: ['deleted_at' => null, 'restored_by' => $admin->id],
                reason: $reason ?? 'Pemulihan transaksi oleh administrator',
                actor: $admin
            );

            return $locked->fresh();
        });
    }
}
