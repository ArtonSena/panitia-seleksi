<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lamaran_dokumens', function (Blueprint $table) {
            $table->string('status', 30)->default('Pending')->after('is_tambahan');
            $table->text('catatan')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('lamaran_dokumens', function (Blueprint $table) {
            $table->dropColumn(['status', 'catatan']);
        });
    }
};

