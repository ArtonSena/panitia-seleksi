<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengumumanDetail extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'Draft';
    public const STATUS_TERJADWAL = 'Terjadwal';
    public const STATUS_TERPUBLIKASI = 'Terpublikasi';
    public const STATUS_KEDALUWARSA = 'Kedaluwarsa';

    protected $table = 'pengumuman_details';

    protected $fillable = [
        'pengumuman_id',
        'user_id',
        'judul',
        'isi',
        'file_pdf',
        'file_pdf_name',
        'published_at',
        'unpublished_at',
        'is_draft',
        'views_count',
        'downloads_count',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'unpublished_at' => 'datetime',
            'is_draft' => 'boolean',
            'views_count' => 'integer',
            'downloads_count' => 'integer',
        ];
    }

    public function pengumuman(): BelongsTo
    {
        return $this->belongsTo(Pengumuman::class, 'pengumuman_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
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

    /**
     * Scope pengumuman yang sudah selesai/diarsipkan (kedaluwarsa atau jabatan berstatus selesai).
     */
    public function scopeArchived(Builder $query): Builder
    {
        $now = Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s');

        return $query
            ->where('is_draft', false)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', $now)
            ->where(function (Builder $q) use ($now) {
                $q->where(function (Builder $expired) use ($now) {
                    $expired->whereNotNull('unpublished_at')
                        ->where('unpublished_at', '<', $now);
                })->orWhereHas('pengumuman.jabatan', function (Builder $jab) {
                    $jab->where('status', Jabatan::STATUS_SELESAI);
                });
            });
    }

    public function isPubliclyAccessible(): bool
    {
        return in_array($this->status, [
            self::STATUS_TERPUBLIKASI,
            self::STATUS_KEDALUWARSA,
        ], true);
    }
}

