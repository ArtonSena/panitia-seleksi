<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'nik', 'email', 'tempat_lahir', 'tanggal_lahir', 'no_hp', 'alamat_ktp', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'tanggal_lahir' => 'date',
            'password' => 'hashed',
        ];
    }

    public function isProfileComplete(): bool
    {
        return count($this->missingProfileFields()) === 0;
    }

    /**
     * Daftar field wajib profil pelamar yang belum terisi dengan valid.
     *
     * @return array<int, string>
     */
    public function missingProfileFields(): array
    {
        $missing = [];

        $isFilled = static function (?string $value): bool {
            $trimmed = trim((string) $value);
            return $trimmed !== '' && $trimmed !== '-';
        };

        if (! $isFilled($this->name)) {
            $missing[] = 'Nama Lengkap';
        }
        if (! $isFilled($this->nik)) {
            $missing[] = 'NIK';
        }
        if (! $isFilled($this->tempat_lahir)) {
            $missing[] = 'Tempat Lahir';
        }
        if ($this->tanggal_lahir === null) {
            $missing[] = 'Tanggal Lahir';
        }
        if (! $isFilled($this->no_hp)) {
            $missing[] = 'Nomor HP';
        }
        if (! $isFilled($this->alamat_ktp)) {
            $missing[] = 'Alamat sesuai KTP';
        }

        return $missing;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPelamar(): bool
    {
        return $this->role === 'pelamar';
    }

    public function lamarans(): HasMany
    {
        return $this->hasMany(Lamaran::class, 'user_id');
    }
}
