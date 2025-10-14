<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Student extends Model
{


    protected $fillable = [
        'name', 'email', 'mobile', 'course', 'admission_date', 'profile_photo'
    ];
}
