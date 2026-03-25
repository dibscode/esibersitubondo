<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_VERIFIED = 'verified';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_EXPIRED = 'expired';

    protected $fillable = [
        'registration_code',
        'nik',
        'nama',
        'alamat',
        'jenis_kelamin',
        'nomor_plat',
        'merk_kendaraan',
        'tahun_kendaraan',
        'motor_photo_path',
        'proof_image_path',
        'status',
        'expires_at',
        'verified_at',
        'rejected_at',
        'rejection_reason',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'verified_at' => 'datetime',
        'rejected_at' => 'datetime',
        'tahun_kendaraan' => 'integer',
    ];

    public static function purgeExpired(): int
    {
        // Revisi: data expired tidak dihapus. Cukup ditandai status=expired.
        return (int) static::query()
            ->where('status', self::STATUS_PENDING)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->update([
                'status' => self::STATUS_EXPIRED,
            ]);
    }

    public static function generateCode(): string
    {
        $date = now()->format('Ymd');

        do {
            $rand = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $code = "SSB-{$date}-{$rand}";
        } while (static::query()->where('registration_code', $code)->exists());

        return $code;
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isVerified(): bool
    {
        return $this->status === self::STATUS_VERIFIED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }
}
