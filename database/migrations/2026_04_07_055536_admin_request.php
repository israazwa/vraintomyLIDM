<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('admin_requests', function (Blueprint $table) {
            $table->id();
            $table->string('nama_guru');
            $table->string('nip_nik')->unique();
            $table->string('email')->unique();
            $table->string('sekolah');
            $table->enum('status_permintaan', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->enum('persetujuan_superadmin', ['belum', 'disetujui', 'ditolak'])->default('belum');
            $table->enum('persetujuan_sekolah', ['belum', 'disetujui', 'ditolak'])->default('belum');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
