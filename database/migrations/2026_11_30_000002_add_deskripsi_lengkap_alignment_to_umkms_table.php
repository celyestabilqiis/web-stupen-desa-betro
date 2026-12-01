<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('umkms', function (Blueprint $table): void {
            $table->string('deskripsi_lengkap_alignment', 10)->default('left')->after('deskripsi_lengkap');
        });
    }

    public function down(): void
    {
        Schema::table('umkms', function (Blueprint $table): void {
            $table->dropColumn('deskripsi_lengkap_alignment');
        });
    }
};
