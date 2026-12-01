<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class LamaranDokumen extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'Pending';
    public const STATUS_APPROVED = 'Approved';
    public const STATUS_REJECTED = 'Rejected';

    protected $table = 'lamaran_dokumens';

    protected $fillable = [
        'lamaran_id',
        'persyaratan_id',
        'pelamar_dokumen_id',
        'nama_dokumen',
        'file_path',
        'file_original_name',
        'is_tambahan',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'is_tambahan' => 'boolean',
        ];
    }

    public function lamaran(): BelongsTo
    {
        return $this->belongsTo(Lamaran::class, 'lamaran_id');
    }

    public function persyaratan(): BelongsTo
    {
        return $this->belongsTo(Persyaratan::class, 'persyaratan_id');
    }

    public function pelamarDokumen(): BelongsTo
    {
        return $this->belongsTo(PelamarDokumen::class, 'pelamar_dokumen_id');
    }

    public function hasFile(): bool
    {
        return ! empty($this->file_path) && Storage::disk('public')->exists($this->file_path);
    }
}

