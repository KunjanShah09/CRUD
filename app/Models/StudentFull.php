<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model as Eloquent;

class StudentFull extends Eloquent
{
    protected $connection = 'mongodb';
    protected $collection = 'students_full';

    protected $fillable = [
        'name', 'email', 'password', 'mobile', 'gender', 'hobbies',
        'course', 'admission_date', 'preferred_time', 'interview_schedule',
        'age', 'skill_level', 'favorite_color', 'portfolio_url', 'about',
        'profile_photo', 'form_source'
    ];
}
