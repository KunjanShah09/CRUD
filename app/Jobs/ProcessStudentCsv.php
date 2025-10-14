<?php

namespace App\Jobs;
use App\Events\StudentCsvProcessed;
use App\Models\StudentFull;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProcessStudentCsv implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected string $filePath;

    public function __construct(string $filePath)
    {
        $this->filePath = $filePath;
    }

  public function handle(): void
{
         $logger = Log::channel('student_csv');
       $logger->info('Job started', ['file' => $this->filePath]);

    $file = Storage::disk('public')->path($this->filePath);

    if (!file_exists($file)) {
        $logger->error("CSV file not found", ['file' => $file]);
        return;
    }

    // Read CSV content safely (remove BOM if present)
    $content = file_get_contents($file);
    $content = preg_replace('/^\xEF\xBB\xBF/', '', $content); // remove BOM
    $lines = array_filter(array_map('trim', explode("\n", $content)));

    if (empty($lines)) {
        $logger->warning("CSV is empty", ['file' => $file]);
        return;
    }

    $header = [
        'name', 'email', 'mobile', 'gender', 'course', 'admission_date',
        'preferred_time', 'interview_schedule', 'age', 'skill_level',
        'favorite_color', 'portfolio_url', 'about', 'form_source',
        'hobbies', 'profile_photo', 'password'
    ];

    $existingEmails = StudentFull::pluck('email')->map(fn($e) => strtolower(trim($e)))->toArray();
    $batchEmails = []; // track duplicates in same CSV

    foreach ($lines as $index => $line) {
        if ($index === 0 && str_contains(strtolower($line), 'name')) {
            $logger->info("Skipping header row in CSV");
            continue;
        }

        $rowData = str_getcsv($line);
        if (count(array_filter($rowData)) === 0) continue;

        $rowData = array_pad($rowData, count($header), null);

        $row = [];
        foreach ($header as $i => $key) {
            $row[$key] = $rowData[$i] ?? null;
        }

        $row = array_map(fn($v) => $v !== null ? trim($v) : null, $row);

        if (isset($row['email'])) {
            $row['email'] = strtolower($row['email']);
        }

        if (empty($row['email'])) {
            $logger->error("Row #{$index} skipped: email missing", ['row' => $row]);
            continue;
        }

    if (in_array($row['email'], $existingEmails) || in_array($row['email'], $batchEmails)) {
    $logger->error("Row #{$index} skipped: duplicate email", ['row' => $row]);

    // Fire error notification event
    event(new StudentCsvProcessed(
        null, // No student ID since this row failed
        basename($this->filePath),
        'error', // custom status
        "Row #{$index} skipped: duplicate email ({$row['email']})"
    ));

    continue;
}


        $validator = validator($row, [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students_full,email',
            'mobile' => 'required',
            'gender' => 'required|in:Male,Female,Other',
            'course' => 'required|string',
            'admission_date' => 'required|date',
            'preferred_time' => 'nullable',
            'interview_schedule' => 'nullable|date',
            'age' => 'nullable|integer',
            'skill_level' => 'nullable|integer|min:0|max:10',
            'favorite_color' => 'nullable|string',
            'portfolio_url' => 'nullable|url',
            'about' => 'nullable|string',
            'form_source' => 'nullable|string',
            'hobbies' => 'nullable|string',
            'profile_photo' => 'nullable|string',
            'password' => 'nullable|string|min:6',
        ]);

        if ($validator->fails()) {
            // $logger as ERROR with details
            $logger->error("Row #{$index} validation failed", [
                'email' => $row['email'] ?? null,
                'errors' => $validator->errors()->all(),
                'row' => $row
            ]);
            continue;
        }

        $validated = $validator->validated();
        $validated['password'] = !empty($validated['password']) ? Hash::make($validated['password']) : Hash::make('123456');

        if (!empty($validated['hobbies'])) {
            $validated['hobbies'] = array_map('trim', explode(',', $validated['hobbies']));
        }

        try {
           $student= StudentFull::create($validated);
           $csvname=basename($this->filePath);
           event(new StudentCsvProcessed(
           $student->id,       
    $csvname,           
    'completed',        
    "CSV processing completed successfully for {$csvname}" 
));
               $logger->info("StudentCsvProcessed event fired", [
                   'student_id' => $student->id,
                   'csvname' => $csvname
               ]);
            $batchEmails[] = $validated['email'];
            $logger->info("Row #{$index} inserted successfully", ['email' => $validated['email']]);
        } catch (\Throwable $e) {
            $logger->error("Row #{$index} insert failed", [
                'email' => $validated['email'] ?? null,
                'error' => $e->getMessage(),
                'row' => $validated
            ]);
        }
    }

    if (Storage::disk('public')->exists($this->filePath)) {
        Storage::disk('public')->delete($this->filePath);
        $logger->info("CSV deleted after processing", ['file' => $this->filePath]);
    }

    $logger->info("CSV processing complete for: {$this->filePath}");
}
}
