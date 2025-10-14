<?php

namespace App\Listeners;

use App\Events\StudentCsvProcessed;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
class HandleStudentCsvProcessed
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
  
public function handle(StudentCsvProcessed $event)
{
    Log::info('HandleStudentCsvProcessed listener started', [
        'student_id' => $event->studentId,
        'file_name' => $event->fileName,
        'status' => $event->status,
        'message' => $event->message
    ]);

    try {
        $notification = \App\Models\StudentNotification::create([
            'student_id' => $event->studentId,
            'file_name' => $event->fileName,
            'status' => $event->status, // ✅ store success/error
            'message' => $event->message,
            'action' => 'csv_processed',
            'read' => false,
        ]);

        Log::info('StudentNotification stored', [
            'id' => $notification->id ?? null,
            'student_id' => $event->studentId,
            'file_name' => $event->fileName,
            'status' => $event->status
        ]);
    } catch (\Throwable $e) {
        Log::error('StudentNotification store failed', [
            'error' => $e->getMessage(),
            'student_id' => $event->studentId,
            'file_name' => $event->fileName,
            'status' => $event->status
        ]);
    }
}


}