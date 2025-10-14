<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class StudentCsvProcessed implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
public ?string $studentId;
    public string $fileName;
    public string $status;
    public string $message;

    public function __construct(?string $studentId, string $fileName, string $status, string $message)
    {
           $this->studentId = $studentId;
    $this->fileName = $fileName;
    $this->status = $status;
    $this->message = $message;
    }

    // This determines the channel UI will listen to
    public function broadcastOn()
    {
        return ['student-csv-channel'];
    }

    public function broadcastAs()
    {
        return 'student.csv.processed';
    }
}
