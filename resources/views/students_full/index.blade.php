@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Students List</h1>
    
   

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('students_full.create') }}" class="btn btn-primary mb-3">Add New Student</a>
    <form action="{{ route('students_full.uploadCsv') }}" method="POST" enctype="multipart/form-data" class="d-flex align-items-center">
        @csrf
        <input type="file" name="csv_file" accept=".csv" required class="form-control me-2" style="width: 250px;">
        <button type="submit" class="btn btn-success">Upload CSV</button>
    </form>

   @if($students->count() > 0)
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Gender</th>
            <th>Course</th>
            <th>Admission Date</th>
            <th>Profile Photo</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as $student)
        <tr>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->mobile }}</td>
            <td>{{ $student->gender }}</td>
            <td>{{ $student->course }}</td>
            <td>{{ $student->admission_date }}</td>
            <td>
                @if($student->profile_photo)
                    <img src="{{ asset('storage/' . $student->profile_photo) }}" width="50" class="rounded">
                @endif
            </td>
            <td>
                <a href="{{ route('students_full.show', $student->id) }}" class="btn btn-sm btn-info">View</a>
                <a href="{{ route('students_full.edit', $student->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('students_full.destroy', $student->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- Pagination links -->
<div class="d-flex justify-content-center">
    {{ $students->links('pagination::bootstrap-5') }}
</div>

@else
<p>No students found.</p>
@endif

</div>
@endsection