<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StudentActionNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $student;
    protected $action;

    public function __construct($student, $action = 'created')
    {
        $this->student = $student;
        $this->action = $action;
    }

    public function via($notifiable)
    {
        return ['mail']; // you can add 'database' or 'slack' later
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject("Student {$this->action} successfully")
            ->greeting("Hello Admin,")
            ->line("A student record has been {$this->action}.")
            ->line("**Name:** {$this->student->name}")
            ->line("**Email:** {$this->student->email}")
            ->line("**Course:** {$this->student->course}")
            ->action('View Student', url('/students_full/' . $this->student->id))
            ->line('Thank you for using our system!');
    }
}
