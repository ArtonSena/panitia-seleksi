<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('jabatans', function (Blueprint $table) {
            $table->string('instansi')->nullable()->after('nama');
            $table->string('syarat_minimal_golongan')->nullable()->after('instansi');
            $table->unsignedInteger('kuota')->default(0)->after('syarat_minimal_golongan');
            $table->dateTime('tanggal_mulai')->nullable()->after('kuota');
            $table->dateTime('tanggal_selesai')->nullable()->after('tanggal_mulai');
            $table->string('status', 20)->default('draft')->after('tanggal_selesai');
            $table->text('deskripsi')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jabatans', function (Blueprint $table) {
            $table->dropColumn([
                'instansi',
                'syarat_minimal_golongan',
                'kuota',
                'tanggal_mulai',
                'tanggal_selesai',
                'status',
                'deskripsi',
            ]);
        });
    }
};

