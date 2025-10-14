<?php

namespace App\Listeners;

use App\Events\StudentCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendWelcomeEmail
{
    public function handle(StudentCreated $event)
    {
        // Access data from event
        $student = $event->student;

        // Example action: send an email
        Mail::to($student->email)->send(new WelcomeMail($student));
    }
}
