<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class hasiltest extends Model
{
    //
    protected $table = 'hasil_tests';
    protected $fillable = ['user_id', 'sekolah_id', 'nilai_pretest', 'nilai_posttest', 'created_at', 'updated_at'];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Sekolah (opsional)
    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'sekolah_id');
    }

}
