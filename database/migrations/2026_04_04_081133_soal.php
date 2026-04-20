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
        Schema::create('soals', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->enum('tipe', ['pretest', 'posttest']);
            $table->unsignedBigInteger('sekolah_id');
            $table->string('image')->nullable();
            $table->boolean('benar')->default(false);
            $table->timestamps();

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
