<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class jawaban_siswa extends Model
{
    //
    protected $table = 'jawaban_siswa';
    protected $fillable = ['opsi_jawaban_id', 'user_id', 'soal_id', 'is_correct', 'created_at', 'updated_at', 'tipe'];
    public function opsiJawaban()
    {
        return $this->belongsTo(opsi_jawaban::class, 'opsi_jawaban_id');
    }

    // Relasi ke model Soal (opsional)
    public function soal()
    {
        return $this->belongsTo(Soal::class, 'soal_id');
    }


}
