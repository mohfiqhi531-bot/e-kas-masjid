<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminEmailOtp extends Model
{
    protected $fillable = ['user_id', 'code_hash', 'expires_at', 'sent_at', 'attempts', 'used_at'];
    protected function casts(): array
    {
        return ['expires_at' => 'datetime', 'sent_at' => 'datetime', 'used_at' => 'datetime'];
    }
}
