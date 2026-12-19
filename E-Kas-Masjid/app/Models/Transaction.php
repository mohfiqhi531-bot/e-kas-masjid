<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use HasFactory, SoftDeletes;

    public const TYPE_PEMASUKAN = 'pemasukan';
    public const TYPE_PENGELUARAN = 'pengeluaran';

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'transaction_code',
        'type',
        'category_id',
        'amount',
        'transaction_date',
        'description',
        'proof_path',
        'proof_original_name',
        'proof_mime_type',
        'is_proof_public',
        'is_published',
        'status',
        'created_by',
        'approved_by',
        'approved_at',
        'rejection_reason',
        'deleted_by',
        'deletion_reason',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'transaction_date' => 'date',
            'approved_at' => 'datetime',
            'is_proof_public' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function deleter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function corrections(): HasMany
    {
        return $this->hasMany(TransactionCorrection::class);
    }

    public function pendingCorrections(): HasMany
    {
        return $this->hasMany(TransactionCorrection::class)
            ->where('status', TransactionCorrection::STATUS_PENDING);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeRejected(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_REJECTED);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED)
            ->where('is_published', true);
    }

    public function scopeIncome(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_PEMASUKAN);
    }

    public function scopeExpense(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_PENGELUARAN);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function hasPublicProof(): bool
    {
        return $this->proof_path !== null
            && $this->isApproved()
            && $this->is_published
            && $this->is_proof_public
            && ! $this->trashed();
    }
}
