<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{

    protected $fillable = [
        'name_lengkap',
        'jenis_kelamin',
        'status',
        'keaktifan'
    ];

    //
}
