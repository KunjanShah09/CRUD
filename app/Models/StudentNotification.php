<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model as Eloquent;

class StudentNotification extends Eloquent
{
    protected $connection = 'mongodb';
    protected $collection = 'student_notifications';
    protected $fillable = ['student_id', 'message', 'action', 'read'];
}
