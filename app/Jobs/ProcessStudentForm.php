<?php

namespace App\Jobs;

use App\Models\StudentFull;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Events\StudentCreated;
use Illuminate\Support\Facades\DB;

class ProcessStudentForm implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $action;
    protected $formData;

    /**
     * Create a new job instance.
     */
    public function __construct(string $action, array $formData)
    {
        $this->action = $action;
        $this->formData = $formData;

        Log::info("ProcessStudentForm job dispatched for action: {$this->action}", $formData);
    }

    /**
     * Execute the job.
     */
    public function handle()
    {

        Log::info("ProcessStudentForm job started for action: {$this->action}");

        try {
            switch ($this->action) {
                case 'create':
                    $this->handleCreate();
                    break;

                case 'update':
                    $this->handleUpdate();
                    break;

                case 'delete':
                    $this->handleDelete();
                    break;

                default:
                    throw new \Exception("Unknown StudentJob action: {$this->action}");
            }
        } catch (\Exception $e) {
            Log::error("Error in ProcessStudentForm job", [
                'action' => $this->action,
                'error' => $e->getMessage(),
                'data'  => $this->formData,
            ]);
            throw $e;
        }

        Log::info("ProcessStudentForm job completed for action: {$this->action}");
    }

    /**
     * Handle student creation
     */
    protected function handleCreate()
    {
        $validator = validator($this->formData, [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students_full,email',
            'mobile' => 'required',
            'gender' => 'required',
            'course' => 'required',
            'admission_date' => 'required|date',
            'preferred_time' => 'nullable',
            'interview_schedule' => 'nullable|date',
            'age' => 'nullable|integer',
            'skill_level' => 'nullable|integer',
            'favorite_color' => 'nullable|string',
            'portfolio_url' => 'nullable|url',
            'about' => 'nullable|string',
            'form_source' => 'nullable|string',
            'hobbies' => 'nullable|array',
            'profile_photo' => 'nullable|string',
            'password' => 'nullable|string|min:6',
        ]);

        if ($validator->fails()) {
            Log::warning('Validation failed for create action', [
                'errors' => $validator->errors()->all(),
                'data' => $this->formData
            ]);
            return;
        }

        $validated = $validator->validated();

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $student = StudentFull::create($validated);
        sleep(2);
        event(new StudentCreated($student->id, 'create'));


        Log::info('Student record created successfully', ['id' => $student->_id]);
    }

    /**
     * Handle student update
     */
    protected function handleUpdate()
    {

        // Use the correct key: 'id' in your submitted data
        if (empty($this->formData['id'])) {
            Log::warning('Update action missing student ID', $this->formData);
            return;
        }

        $student = StudentFull::find($this->formData['id']);
        if (!$student) {
            Log::warning('Student not found for update', ['id' => $this->formData['id']]);
            return;
        }

        // Remove the id from update data to avoid trying to set it
        $updateData = $this->formData;
        unset($updateData['id']);

        $student->update($updateData);
        event(new StudentCreated($student, 'update'));
        Log::info('Student record updated successfully', ['id' => $student->_id]);
    }


    /**
     * Handle student deletion
     */
    protected function handleDelete()
    {
        if (empty($this->formData['id'])) {
            Log::warning('Delete action missing student ID', $this->formData);
            return;
        }

        $student = StudentFull::find($this->formData['id']);
        if (!$student) {
            Log::warning('Student not found for deletion', ['id' => $this->formData['id']]);
            return;
        }

        $student->delete();
        event(new StudentCreated($student, 'delete'));
        Log::info('Student record deleted successfully', ['id' => $this->formData['id']]);
    }
}
