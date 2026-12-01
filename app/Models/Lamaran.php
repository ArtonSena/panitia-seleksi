<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lamaran extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_REGISTRASI = 'registrasi';
    public const STATUS_PERBAIKAN_BERKAS = 'perbaikan_berkas';
    public const STATUS_PERBAIKAN_DIKIRIM = 'perbaikan_dikirim';
    public const STATUS_ADMINISTRASI_DITERIMA = 'administrasi_diterima_panitia';
    public const STATUS_LOLOS_ADMINISTRASI = 'lolos_administrasi';
    public const STATUS_UJI_KOMPETENSI = 'uji_kompetensi';
    public const STATUS_GUGUR = 'gugur';

    protected $table = 'lamarans';

    protected $fillable = [
        'user_id',
        'jabatan_id',
        'no_registrasi',
        'status',
        'catatan',
    ];

    /**
     * Daftar status resmi lamaran untuk Review Admin dan Status Pelamar.
     *
     * @return array<string, string>
     */
    public static function statusOptions(): array
    {
        return [
            self::STATUS_REGISTRASI => 'Registrasi',
            self::STATUS_PERBAIKAN_BERKAS => 'Perbaikan Berkas',
            self::STATUS_PERBAIKAN_DIKIRIM => 'Perbaikan Dikirim',
            self::STATUS_ADMINISTRASI_DITERIMA => 'Administrasi Diterima Panitia',
            self::STATUS_LOLOS_ADMINISTRASI => 'Lolos Administrasi',
            self::STATUS_UJI_KOMPETENSI => 'Uji Kompetensi',
            self::STATUS_GUGUR => 'Gugur',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        $key = strtolower((string) $this->status);
        $map = self::statusOptions() + [
            'dikirim' => 'Registrasi',
            'approve' => 'Approve',
            'approved' => 'Approve',
            'disetujui' => 'Approve',
            'diterima' => 'Approve',
        ];

        return $map[$key] ?? ucfirst(str_replace('_', ' ', (string) $this->status));
    }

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
