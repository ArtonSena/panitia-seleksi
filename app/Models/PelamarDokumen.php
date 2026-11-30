<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PelamarDokumen extends Model
{
    use HasFactory;

    protected $table = 'pelamar_dokumens';

    protected $fillable = [
        'user_id',
        'nama_dokumen',
        'file_path',
        'file_original_name',
        'status',
        'catatan',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function hasFile(): bool
    {
        return ! empty($this->file_path) && Storage::disk('public')->exists($this->file_path);
    }
}
