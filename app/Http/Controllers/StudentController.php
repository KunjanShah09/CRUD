<?php

namespace App\Http\Controllers;
use App\Jobs\SendWelcomeEmail;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }
     public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:students,email',
            'mobile' => 'required|string',
            'course' => 'required|string',
            'admission_date' => 'required|date',
            'profile_photo' => 'nullable|image|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = $request->file('profile_photo')->store('profile_photos', 'public');
        }

       $student= Student::create($data);
SendWelcomeEmail::dispatch($student);
        return redirect()->route('students.index')->with('success', 'Student added successfully!');
    }
     public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string',
               'email' => 'required|email|unique:students,email,' . $student->id,
            'mobile' => 'required|string',
            'course' => 'required|string',
            'admission_date' => 'required|date',
            'profile_photo' => 'nullable|image|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('profile_photo')) {
            // Delete old photo if exists
            if ($student->profile_photo) {
                Storage::disk('public')->delete($student->profile_photo);
            }
            $data['profile_photo'] = $request->file('profile_photo')->store('profile_photos', 'public');
        }

        $student->update($data);

        return redirect()->route('students.index')->with('success', 'Student updated successfully!');
    }
        public function destroy(Student $student)
    {
        if ($student->profile_photo) {
            Storage::disk('public')->delete($student->profile_photo);
        }
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
}
