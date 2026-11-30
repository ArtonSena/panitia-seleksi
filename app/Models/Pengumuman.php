<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengumuman extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'Draft';
    public const STATUS_TERJADWAL = 'Terjadwal';
    public const STATUS_TERPUBLIKASI = 'Terpublikasi';
    public const STATUS_KEDALUWARSA = 'Kedaluwarsa';

    protected $table = 'pengumumans';

    protected $fillable = [
        'user_id',
        'jabatan_id',
        'judul',
        'isi',
        'gambar',
        'dokumen_pdf',
        'tahapan',
        'published_at',
        'unpublished_at',
        'is_draft',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'unpublished_at' => 'datetime',
            'is_draft' => 'boolean',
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

    public function details(): HasMany
    {
        return $this->hasMany(PengumumanDetail::class, 'pengumuman_id');
    }

    public function getJabatanLabelAttribute(): string
    {
        return $this->jabatan?->nama ?? 'Semua Jabatan';
    }

    public function getStatusAttribute(): string
    {
        if ($this->is_draft || $this->published_at === null) {
            return self::STATUS_DRAFT;
        }

        $now = Carbon::now('Asia/Jakarta');
        $publishAt = Carbon::parse($this->published_at->format('Y-m-d H:i:s'), 'Asia/Jakarta');

        if ($now->lt($publishAt)) {
            return self::STATUS_TERJADWAL;
        }

        if ($this->unpublished_at !== null) {
            $unpublishAt = Carbon::parse($this->unpublished_at->format('Y-m-d H:i:s'), 'Asia/Jakarta');
            if ($now->gt($unpublishAt)) {
                return self::STATUS_KEDALUWARSA;
            }
        }

        return self::STATUS_TERPUBLIKASI;
    }

    public function scopePublishedNow(Builder $query): Builder
    {
        $now = Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s');

        return $query
            ->where('is_draft', false)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', $now)
            ->where(function (Builder $q) use ($now) {
                $q->whereNull('unpublished_at')
                    ->orWhere('unpublished_at', '>=', $now);
            });
    }
}

