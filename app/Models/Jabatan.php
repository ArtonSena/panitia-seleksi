<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jabatan extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_DIBUKA = 'dibuka';
    public const STATUS_DITUTUP = 'ditutup';
    public const STATUS_SELESAI = 'selesai';

    protected $table = 'jabatans';

    protected $fillable = [
        'nama',
        'instansi',
        'syarat_minimal_golongan',
        'kuota',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'deskripsi',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'kuota' => 'integer',
            'tanggal_mulai' => 'datetime',
            'tanggal_selesai' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function pengumumans(): HasMany
    {
        return $this->hasMany(Pengumuman::class, 'jabatan_id');
    }

    public function lamarans(): HasMany
    {
        return $this->hasMany(Lamaran::class, 'jabatan_id');
    }

    public function persyaratans(): HasMany
    {
        return $this->hasMany(Persyaratan::class, 'jabatan_id')->orderBy('id');
    }

    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'jabatan_id')->orderBy('tanggal_mulai');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_DIBUKA => 'Dibuka',
            self::STATUS_DITUTUP => 'Ditutup',
            self::STATUS_SELESAI => 'Selesai',
            default => 'Draft',
        };
    }

    public function isOpenForApplication(): bool
    {
        if ($this->status !== self::STATUS_DIBUKA) {
            return false;
        }

        $now = Carbon::now('Asia/Jakarta');

        if ($this->tanggal_mulai !== null) {
            $start = Carbon::parse($this->tanggal_mulai->format('Y-m-d H:i:s'), 'Asia/Jakarta');
            if ($now->lt($start)) {
                return false;
            }
        }

        if ($this->tanggal_selesai !== null) {
            $end = Carbon::parse($this->tanggal_selesai->format('Y-m-d H:i:s'), 'Asia/Jakarta');
            if ($now->gt($end)) {
                return false;
            }
        }

        return true;
    }

    public function scopeOpenForRegistration(Builder $query): Builder
    {
        $now = Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s');

        return $query
            ->where('status', self::STATUS_DIBUKA)
            ->where(function (Builder $q) use ($now) {
                $q->whereNull('tanggal_mulai')
                    ->orWhere('tanggal_mulai', '<=', $now);
            })
            ->where(function (Builder $q) use ($now) {
                $q->whereNull('tanggal_selesai')
                    ->orWhere('tanggal_selesai', '>=', $now);
            });
    }
}
