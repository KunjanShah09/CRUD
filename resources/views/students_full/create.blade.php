@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Add New Student</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students_full.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Name -->
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}">
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control">
        </div>

        <!-- Mobile -->
        <div class="mb-3">
            <label>Mobile</label>
            <input type="text" name="mobile" class="form-control" value="{{ old('mobile') }}">
        </div>

        <!-- Gender -->
        <div class="mb-3">
            <label>Gender</label><br>
            <label><input type="radio" name="gender" value="Male" {{ old('gender')=='Male' ? 'checked' : '' }}> Male</label>
            <label class="ms-3"><input type="radio" name="gender" value="Female" {{ old('gender')=='Female' ? 'checked' : '' }}> Female</label>
            <label class="ms-3"><input type="radio" name="gender" value="Other" {{ old('gender')=='Other' ? 'checked' : '' }}> Other</label>
        </div>

        <!-- Hobbies -->
        <div class="mb-3">
            <label>Hobbies</label><br>
            @php $hobbies = ['Reading', 'Cricket', 'Music', 'Traveling']; @endphp
            @foreach ($hobbies as $hobby)
                <label class="me-3">
                    <input type="checkbox" name="hobbies[]" value="{{ $hobby }}"
                        {{ (is_array(old('hobbies')) && in_array($hobby, old('hobbies'))) ? 'checked' : '' }}>
                    {{ $hobby }}
                </label>
            @endforeach
        </div>

        <!-- Course -->
        <div class="mb-3">
            <label>Course</label>
            <select name="course" class="form-control">
                <option value="">-- Select Course --</option>
                <option value="BScIT" {{ old('course')=='BScIT' ? 'selected' : '' }}>BScIT</option>
                <option value="BCom" {{ old('course')=='BCom' ? 'selected' : '' }}>BCom</option>
                <option value="BA" {{ old('course')=='BA' ? 'selected' : '' }}>BA</option>
                <option value="BMS" {{ old('course')=='BMS' ? 'selected' : '' }}>BMS</option>
            </select>
        </div>

        <!-- Admission Date -->
        <div class="mb-3">
            <label>Admission Date</label>
            <input type="date" name="admission_date" class="form-control" value="{{ old('admission_date') }}">
        </div>

        <!-- Time -->
        <div class="mb-3">
            <label>Preferred Time</label>
            <input type="time" name="preferred_time" class="form-control" value="{{ old('preferred_time') }}">
        </div>

        <!-- Datetime Local -->
        <div class="mb-3">
            <label>Interview Schedule</label>
            <input type="datetime-local" name="interview_schedule" class="form-control" value="{{ old('interview_schedule') }}">
        </div>

        <!-- Age -->
        <div class="mb-3">
            <label>Age</label>
            <input type="number" name="age" class="form-control" min="10" max="100" value="{{ old('age') }}">
        </div>

        <!-- Skill Level -->
        <div class="mb-3">
            <label>Skill Level</label>
            <input type="range" name="skill_level" class="form-range" min="0" max="10" value="{{ old('skill_level', 5) }}">
        </div>

        <!-- Favorite Color -->
        <div class="mb-3">
            <label>Favorite Color</label>
            <input type="color" name="favorite_color" class="form-control form-control-color" value="{{ old('favorite_color', '#0000ff') }}">
        </div>

        <!-- Portfolio URL -->
        <div class="mb-3">
            <label>Portfolio URL</label>
            <input type="url" name="portfolio_url" class="form-control" value="{{ old('portfolio_url') }}">
        </div>

        <!-- About Yourself -->
        <div class="mb-3">
            <label>About Yourself</label>
            <textarea name="about" class="form-control" rows="3">{{ old('about') }}</textarea>
        </div>

        <!-- Profile Photo -->
        <div class="mb-3">
            <label>Profile Photo</label>
            <input type="file" name="profile_photo" class="form-control">
        </div>

        <!-- Hidden Field -->
        <input type="hidden" name="form_source" value="student_registration">

        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('students_full.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
