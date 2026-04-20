<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class setting extends Model
{
    //
    protected $table = 'settings';
    protected $fillable = ['sekolah_id', 'passing_score_pretest', 'passing_score_posttest'];

}
