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
        //
        Schema::create('hasil_tests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // siswa
            $table->unsignedBigInteger('sekolah_id'); // relasi sekolah
            $table->integer('nilai_pretest')->nullable();
            $table->integer('nilai_posttest')->nullable();
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('sekolah_id')->references('id')->on('sekolahs')->onDelete('cascade');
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
