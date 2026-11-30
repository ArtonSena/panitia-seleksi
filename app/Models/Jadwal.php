<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jadwal extends Model
{
    use HasFactory;

    public const STATUS_TERJADWAL = 'Terjadwal';
    public const STATUS_BERLANGSUNG = 'Berlangsung';
    public const STATUS_SELESAI = 'Selesai';

    protected $table = 'jadwals';

    protected $fillable = [
        'jabatan_id',
        'user_id',
        'nama_kegiatan',
        'lokasi',
        'tanggal_mulai',
        'tanggal_selesai',
        'tautan_zoom',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'datetime',
            'tanggal_selesai' => 'datetime',
        ];
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getJabatanLabelAttribute(): string
    {
        return $this->jabatan?->nama ?? 'Semua Jabatan';
    }

    public function getStatusAttribute(): string
    {
        $now = Carbon::now('Asia/Jakarta');
        $start = Carbon::parse($this->tanggal_mulai->format('Y-m-d H:i:s'), 'Asia/Jakarta');
        $end = Carbon::parse($this->tanggal_selesai->format('Y-m-d H:i:s'), 'Asia/Jakarta');

        if ($now->lt($start)) {
            return self::STATUS_TERJADWAL;
        }

        if ($now->lte($end)) {
            return self::STATUS_BERLANGSUNG;
        }

        return self::STATUS_SELESAI;
    }

    /**
     * Scope jadwal yang sudah memasuki H-15 (atau sedang berlangsung) dan belum selesai.
     */
    public function scopeUpcomingWithinDays(Builder $query, int $days = 15): Builder
    {
        $now = Carbon::now('Asia/Jakarta');
        $nowStr = $now->format('Y-m-d H:i:s');
        $limitStr = $now->copy()->addDays($days)->endOfDay()->format('Y-m-d H:i:s');

        return $query
            ->where('tanggal_selesai', '>=', $nowStr)
            ->where('tanggal_mulai', '<=', $limitStr)
            ->orderBy('tanggal_mulai', 'asc');
    }
}

