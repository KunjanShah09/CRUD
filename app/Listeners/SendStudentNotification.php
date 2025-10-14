<?php
namespace App\Listeners;

use App\Events\StudentCreated;
use App\Models\StudentFull;
use App\Models\StudentNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SendStudentNotification
{
    public function handle(StudentCreated $event)
    {
        $studentId = $event->userId;
        $action = $event->action;

        try {
            // 🔧 Reconnect DB (important for queued jobs)
            DB::purge();
            DB::reconnect();

            $student = StudentFull::find($studentId);

            if (!$student) {
                Log::error("Student not found for ID {$studentId} in SendStudentNotification");
                return;
            }

            switch ($action) {
                case 'create':
                    $message = "Student created: ID {$student->id}, Name: {$student->name}, Email: {$student->email}";
                    break;

                case 'update':
                    $message = "Student updated: ID {$student->id}, Name: {$student->name}, Email: {$student->email}";
                    break;

                case 'delete':
                    $message = "Student deleted: ID {$student->id}, Name: {$student->name}, Email: {$student->email}";
                    break;

                default:
                    $message = "Unknown action '{$action}' for ID {$student->id}";
                    break;
            }

            StudentNotification::create([
                'student_id' => $student->id,
                'message' => $message,
                'action' => $action,
                'read' => false,
            ]);

            Log::info($message);

        } catch (\Exception $e) {
            Log::error('Error in SendStudentNotification: ' . $e->getMessage(), [
                'student_id' => $studentId,
                'action' => $action,
            ]);
        }
    }
}
