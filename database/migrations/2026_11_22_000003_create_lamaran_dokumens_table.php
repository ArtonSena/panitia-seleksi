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
        Schema::create('pelamar_dokumens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama_dokumen');
            $table->string('file_path');
            $table->string('file_original_name');
            $table->timestamps();
        });

        Schema::create('lamaran_dokumens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lamaran_id')->constrained('lamarans')->cascadeOnDelete();
            $table->foreignId('persyaratan_id')->nullable()->constrained('persyaratans')->cascadeOnDelete();
            $table->foreignId('pelamar_dokumen_id')->nullable()->constrained('pelamar_dokumens')->nullOnDelete();
            $table->string('nama_dokumen');
            $table->string('file_path');
            $table->string('file_original_name');
            $table->boolean('is_tambahan')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lamaran_dokumens');
        Schema::dropIfExists('pelamar_dokumens');
    }
};

