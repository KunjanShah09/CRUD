@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Student</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

<form action="{{ route('students_full.update', $studentFull->id) }}" method="POST" enctype="multipart/form-data">
<!-- <input type="hidden" name="id" value="{{ $studentFull->_id ?? $studentFull->id }}"> -->

        @csrf
        @method('PUT')

        <!-- Name -->
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $studentFull->name) }}">
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $studentFull->email) }}">
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control">
            <small class="text-muted">Leave blank to keep current password</small>
        </div>

        <!-- Mobile -->
        <div class="mb-3">
            <label>Mobile</label>
            <input type="text" name="mobile" class="form-control" value="{{ old('mobile', $studentFull->mobile) }}">
        </div>

        <!-- Gender -->
        <div class="mb-3">
            <label>Gender</label><br>
            @php $genders = ['Male', 'Female', 'Other']; @endphp
            @foreach($genders as $gender)
                <label class="me-3">
                    <input type="radio" name="gender" value="{{ $gender }}" {{ old('gender', $studentFull->gender) == $gender ? 'checked' : '' }}>
                    {{ $gender }}
                </label>
            @endforeach
        </div>

        <!-- Hobbies -->
        <div class="mb-3">
            <label>Hobbies</label><br>
            @php $hobbies = ['Reading', 'Cricket', 'Music', 'Traveling']; @endphp
            @foreach ($hobbies as $hobby)
                <label class="me-3">
                    <input type="checkbox" name="hobbies[]" value="{{ $hobby }}"
                        {{ (is_array(old('hobbies', $studentFull->hobbies ?? [])) && in_array($hobby, old('hobbies', $studentFull->hobbies ?? []))) ? 'checked' : '' }}>
                    {{ $hobby }}
                </label>
            @endforeach
        </div>

        <!-- Course -->
        <div class="mb-3">
            <label>Course</label>
            <select name="course" class="form-control">
                <option value="">-- Select Course --</option>
                @php $courses = ['BScIT','BCom','BA','BMS']; @endphp
                @foreach($courses as $course)
                    <option value="{{ $course }}" {{ old('course', $studentFull->course) == $course ? 'selected' : '' }}>{{ $course }}</option>
                @endforeach
            </select>
        </div>

        <!-- Admission Date -->
        <div class="mb-3">
            <label>Admission Date</label>
            <input type="date" name="admission_date" class="form-control" value="{{ old('admission_date', $studentFull->admission_date) }}">
        </div>

        <!-- Time -->
        <div class="mb-3">
            <label>Preferred Time</label>
            <input type="time" name="preferred_time" class="form-control" value="{{ old('preferred_time', $studentFull->preferred_time) }}">
        </div>

        <!-- Datetime Local -->
        <div class="mb-3">
            <label>Interview Schedule</label>
            <input type="datetime-local" name="interview_schedule" class="form-control" value="{{ old('interview_schedule', $studentFull->interview_schedule) }}">
        </div>

        <!-- Age -->
        <div class="mb-3">
            <label>Age</label>
            <input type="number" name="age" class="form-control" min="10" max="100" value="{{ old('age', $studentFull->age) }}">
        </div>

        <!-- Skill Level -->
        <div class="mb-3">
            <label>Skill Level</label>
            <input type="range" name="skill_level" class="form-range" min="0" max="10" value="{{ old('skill_level', $studentFull->skill_level ?? 5) }}">
        </div>

        <!-- Favorite Color -->
        <div class="mb-3">
            <label>Favorite Color</label>
            <input type="color" name="favorite_color" class="form-control form-control-color" value="{{ old('favorite_color', $studentFull->favorite_color ?? '#0000ff') }}">
        </div>

        <!-- Portfolio URL -->
        <div class="mb-3">
            <label>Portfolio URL</label>
            <input type="url" name="portfolio_url" class="form-control" value="{{ old('portfolio_url', $studentFull->portfolio_url) }}">
        </div>

        <!-- About Yourself -->
        <div class="mb-3">
            <label>About Yourself</label>
            <textarea name="about" class="form-control" rows="3">{{ old('about', $studentFull->about) }}</textarea>
        </div>

        <!-- Profile Photo -->
        <div class="mb-3">
            <label>Profile Photo</label>
            <input type="file" name="profile_photo" class="form-control">
            @if($studentFull->profile_photo)
                <p>Current Photo:</p>
                <img src="{{ asset('storage/'.$studentFull->profile_photo) }}" width="100">
            @endif
        </div>

        <!-- Hidden Field -->
        <input type="hidden" name="form_source" value="student_registration">

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('students_full.index') }}" class="btn btn-secondary">Back</a>


    </form>
</div>
@endsection
