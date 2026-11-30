<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Persyaratan extends Model
{
    use HasFactory;

    protected $table = 'persyaratans';

    protected $fillable = [
        'jabatan_id',
        'nama_dokumen',
        'keterangan',
        'wajib',
        'template_path',
        'template_original_name',
    ];

    protected function casts(): array
    {
        return [
            'wajib' => 'boolean',
        ];
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }

    public function hasTemplateFile(): bool
    {
        return ! empty($this->template_path)
            && Storage::disk('public')->exists($this->template_path);
    }

    public function getSanitizedNamaAttribute(): string
    {
        return strip_tags((string) $this->nama_dokumen, '<b><strong><i><em><u><br>');
    }

    public function getPlainNamaAttribute(): string
    {
        return trim(html_entity_decode(strip_tags((string) $this->nama_dokumen), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }
}

