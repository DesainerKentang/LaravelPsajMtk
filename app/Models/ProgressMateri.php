<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgressMateri extends Model
{
     protected $table = 'progress_materi';

    protected $fillable = ['user_id', 'materi_id', 'status'];   
}

