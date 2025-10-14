<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessStudentForm;

use App\Models\StudentFull;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class StudentFullController extends Controller
{
    public function index()
    {
        
        $students = StudentFull::all();
          $students = StudentFull::orderBy('id', 'desc')->paginate(10);
        return view('students_full.index', compact('students'));
    }

    public function create()
    {
        return view('students_full.create');
    }

    public function store(Request $request)
    {
        $formData = $request->all();

        // Handle profile photo first
        if ($request->hasFile('profile_photo')) {
            // Store file in public disk and get path
            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $formData['profile_photo'] = $path; // pass path to job, not file object
        }

        // Dispatch job to Beanstalk queue
        // ProcessStudentForm::dispatch('create', $formData);
ProcessStudentForm::dispatch('create', $formData)->onQueue('student_create');
        return redirect()->route('students_full.index')
            ->with('success', 'Form submitted and queued for processing!');
    }

    public function edit($id)
    {
        // Fetch the student by ID or fail with 404
        $studentFull = StudentFull::findOrFail($id);

        // Return the edit view with the fetched record
        return view('students_full.edit', compact('studentFull'));
    }

    
    public function upload(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|mimes:csv,txt|max:2048',
        ]);

        // Step 1: Store the file in public storage (like profile photo)
        $path = $request->file('csv_file')->store('uploads/csv', 'public');

        // Step 2: Dispatch the job with the stored file path
        \App\Jobs\ProcessStudentCsv::dispatch($path)->onQueue('student_csv');


        // Step 3: Redirect back with success message
        return redirect()->route('students_full.index')
            ->with('success', 'CSV file uploaded successfully and queued for processing!');
    }

    public function update(Request $request, $id)
    {

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students_full,email,' . $id, // MongoDB uses _id
            'mobile' => 'required',
            'gender' => 'required',
            'course' => 'required',
            'admission_date' => 'required|date',
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        // Add the MongoDB _id to data so the job knows which record to update
        $data['id'] = $id;

        if (!empty($request->password)) {
            $data['password'] = Hash::make($request->password);
        } else {
            unset($data['password']); // don't update password if empty
        }

        // Handle profile photo
        if ($request->hasFile('profile_photo')) {
            // Delete old photo if exists
            // if ($studentFull->profile_photo) {
            //     Storage::disk('public')->delete($studentFull->profile_photo);
            // }

            $data['profile_photo'] = $request->file('profile_photo')->store('profile_photos', 'public');
        }

        // Queue the update job

        ProcessStudentForm::dispatch('update', $data);

        return redirect()->route('students_full.index')
            ->with('success', 'Student update has been queued for processing!');
    }

    public function show($id)
    {
        $studentFull = StudentFull::find($id);

        if (!$studentFull) {
            return redirect()->route('students_full.index')->with('error', 'Student not found');
        }

        return view('students_full.show', compact('studentFull'));
    }

    public function destroy($id)
    {
        $studentFull = StudentFull::find($id);
        if ($studentFull->profile_photo) {
            Storage::disk('public')->delete($studentFull->profile_photo);
        }
        ProcessStudentForm::dispatch('delete', $studentFull->toArray());

        return redirect()->route('students_full.index')->with('success', 'Student deleted successfully');
    }
}
