<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sekolahs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sekolah');
            $table->string('alamat')->nullable();
            $table->unsignedBigInteger('admin_id')->nullable(); // admin sekolah
            $table->timestamps();
            $table->string('kode_unik')->unique()->nullable();
            $table->foreign('admin_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Insert default sekolah Guest
        DB::table('sekolahs')->insert([
            'nama_sekolah' => 'guest',
            'alamat' => null,
            'admin_id' => null,
            'kode_unik' => 'guest',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('users')->insert([
            'name' => 'Saqiba Isra',
            'email' => '111202315287@mhs.dinus.ac.id',
            'role' => 'superadmin',
            'is_approved' => true,
            'sekolah_id' => 1,
            'kode_unik' => 'guest',
            'email_verified_at' => now(),
            'password' => Hash::make('ngapainngecekmigrasi?'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('users')->insert([
            'name' => 'Isra Azwa',
            'email' => 'israazwa8@gmail.com',
            'role' => 'superadmin',
            'is_approved' => true,
            'sekolah_id' => 1,
            'kode_unik' => 'guest',
            'email_verified_at' => now(),
            'password' => Hash::make('kiwkiwngapain'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
