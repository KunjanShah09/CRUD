@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Student Details</h1>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4>{{ $studentFull->name }}</h4>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    @if($studentFull->profile_photo)
                        <img src="{{ asset('storage/' . $studentFull->profile_photo) }}" class="img-fluid rounded">
                    @else
                        <img src="https://via.placeholder.com/200" class="img-fluid rounded">
                    @endif
                </div>
                <div class="col-md-8">
                    <table class="table table-borderless">
                        <tr>
                            <th>Email:</th>
                            <td>{{ $studentFull->email }}</td>
                        </tr>
                        <tr>
                            <th>Mobile:</th>
                            <td>{{ $studentFull->mobile }}</td>
                        </tr>
                        <tr>
                            <th>Gender:</th>
                            <td>{{ $studentFull->gender }}</td>
                        </tr>
                        <tr>
                            <th>Hobbies:</th>
                            <td>{{ is_array($studentFull->hobbies) ? implode(', ', $studentFull->hobbies) : $studentFull->hobbies }}</td>
                        </tr>
                        <tr>
                            <th>Course:</th>
                            <td>{{ $studentFull->course }}</td>
                        </tr>
                        <tr>
                            <th>Admission Date:</th>
                            <td>{{ $studentFull->admission_date }}</td>
                        </tr>
                        <tr>
                            <th>Preferred Time:</th>
                            <td>{{ $studentFull->preferred_time ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Interview Schedule:</th>
                            <td>{{ $studentFull->interview_schedule ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Age:</th>
                            <td>{{ $studentFull->age ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Skill Level:</th>
                            <td>{{ $studentFull->skill_level ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Favorite Color:</th>
                            <td><span style="display:inline-block;width:20px;height:20px;background-color:{{ $studentFull->favorite_color }}"></span> {{ $studentFull->favorite_color }}</td>
                        </tr>
                        <tr>
                            <th>Portfolio URL:</th>
                            <td>
                                @if($studentFull->portfolio_url)
                                    <a href="{{ $studentFull->portfolio_url }}" target="_blank">{{ $studentFull->portfolio_url }}</a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>About:</th>
                            <td>{{ $studentFull->about ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Form Source:</th>
                            <td>{{ $studentFull->form_source ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            <a href="{{ route('students_full.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection
