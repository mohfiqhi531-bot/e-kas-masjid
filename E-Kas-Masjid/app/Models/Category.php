<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    public const TYPE_PEMASUKAN = 'pemasukan';
    public const TYPE_PENGELUARAN = 'pengeluaran';

    public const TYPES = [
        self::TYPE_PEMASUKAN,
        self::TYPE_PENGELUARAN,
    ];

    protected $fillable = [
        'name',
        'type',
        'description',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeIncome(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_PEMASUKAN);
    }

    public function scopeExpense(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_PENGELUARAN);
    }
}
