<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class opsi_jawaban extends Model
{
    //
    protected $table = 'opsi_jawabans';
    protected $fillable = ['soal_id', 'teks', 'is_correct', 'created_at', 'updated_at'];

    public function soal()
    {
        return $this->belongsTo(Soal::class);
    }

}
