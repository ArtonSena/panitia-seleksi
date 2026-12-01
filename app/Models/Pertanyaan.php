<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pertanyaan extends Model
{
    use HasFactory;

    public const STATUS_BARU = 'baru';
    public const STATUS_SELESAI = 'selesai';

    protected $table = 'pertanyaans';

    protected $fillable = [
        'nama',
        'email',
        'pertanyaan',
        'status',
        'catatan_admin',
        'ditangani_oleh',
        'ditangani_at',
        'balasan_terkirim_at',
    ];

    protected $casts = [
        'ditangani_at' => 'datetime',
        'balasan_terkirim_at' => 'datetime',
    ];

    /**
     * Admin yang terakhir menangani pertanyaan.
     */
    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditangani_oleh');
    }
}

