<?php

namespace App\Services;

use App\Models\AdminEmailOtp;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class AdminEmailOtpService
{
    public function send(User $user): void
    {
        $last = AdminEmailOtp::where('user_id', $user->id)->first();

        if (
            $last &&
            $last->sent_at &&
            $last->sent_at->gt(
                now()->subSeconds(
                    (int) config('security.two_factor.resend_cooldown_seconds', 60)
                )
            )
        ) {
            throw ValidationException::withMessages([
                'code' => 'Tunggu 60 detik sebelum meminta OTP baru.'
            ]);
        }

        $code = (string) random_int(100000, 999999);

        $expiryMinutes = (int) config(
            'security.two_factor.expiry_minutes',
            5
        );

        AdminEmailOtp::updateOrCreate(
            ['user_id' => $user->id],
            [
                'code_hash' => hash_hmac(
                    'sha256',
                    $code,
                    (string) config('app.key')
                ),
                'expires_at' => now()->addMinutes($expiryMinutes),
                'sent_at' => now(),
                'attempts' => 0,
                'used_at' => null,
            ]
        );

        try {
            Mail::raw(
                "Kode OTP E-Kas Masjid Anda adalah: {$code}\n\n" .
                "Kode berlaku selama {$expiryMinutes} menit dan hanya dapat digunakan satu kali. " .
                "Jangan berikan kode ini kepada siapa pun.",
                function ($message) use ($user): void {
                    $message->to($user->email)
                        ->subject('Kode OTP Admin - E-Kas Masjid');
                }
            );
        } catch (\Throwable $exception) {
            AdminEmailOtp::where('user_id', $user->id)->delete();
            throw $exception;
        }
    }

    public function verify(User $user, string $code): bool
    {
        return DB::transaction(function () use ($user, $code): bool {
            $otp = AdminEmailOtp::where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (
                ! $otp ||
                $otp->used_at ||
                $otp->expires_at->isPast() ||
                $otp->attempts >= (int) config('security.two_factor.max_attempts', 5)
            ) {
                return false;
            }

            $hashedCode = hash_hmac(
                'sha256',
                $code,
                (string) config('app.key')
            );

            if (! hash_equals($otp->code_hash, $hashedCode)) {
                $otp->increment('attempts');
                return false;
            }

            $otp->forceFill([
                'used_at' => now(),
            ])->save();

            return true;
        });
    }
}
