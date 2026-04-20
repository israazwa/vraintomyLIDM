<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Soal extends Model
{
    protected $fillable = ['sekolah_id', 'pertanyaan', 'jawaban_benar', 'opsi', 'judul', 'image', 'tipe'];

    public function school()
    {
        return $this->belongsTo(Sekolah::class);
    }

    public function opsiJawaban()
    {
        return $this->hasMany(opsi_jawaban::class, 'soal_id'); // pastikan foreign key benar
    }

    public function jawabanBenar()
    {
        return $this->belongsTo(opsi_jawaban::class, 'jawaban_benar_id');
    }

}
