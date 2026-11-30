<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lamaran extends Model
{
    use HasFactory;

    protected $table = 'lamarans';

    protected $fillable = [
        'user_id',
        'jabatan_id',
        'no_registrasi',
        'status',
        'catatan',
    ];

    protected static function booted(): void
    {
        static::creating(function (Lamaran $lamaran): void {
            if (empty($lamaran->no_registrasi)) {
                $lamaran->no_registrasi = self::generateNoRegistrasi();
            }
        });
    }

    public static function generateNoRegistrasi(): string
    {
        $year = now('Asia/Jakarta')->format('Y');
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ';

        do {
            $code = '';
            for ($i = 0; $i < 5; $i++) {
                $code .= $chars[random_int(0, strlen($chars) - 1)];
            }
            $candidate = "BOGOR-{$year}-{$code}";
        } while (self::where('no_registrasi', $candidate)->exists());

        return $candidate;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }

    public function dokumens(): HasMany
    {
        return $this->hasMany(LamaranDokumen::class, 'lamaran_id');
    }
}
