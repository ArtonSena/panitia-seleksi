<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['nik' => '9999999999'],
            [
                'name' => 'Admin Pansel',
                'email' => 'admin@pansel.bogor.go.id',
                'password' => Hash::make('112233'),
                'role' => 'admin',
            ]
        );
    }
}

