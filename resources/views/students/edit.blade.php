@extends('layout')

@section('content')
<div class="container mt-4">
    <h2>Edit Student</h2>
    <a href="{{ route('students.index') }}" class="btn btn-secondary mb-3">← Back</a>

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" value="{{ $student->name }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>CNIC</label>
            <input type="text" name="cnic" value="{{ $student->cnic }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Gender</label>
            <select name="gender" class="form-control" required>
                <option value="Male" {{ $student->gender == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ $student->gender == 'Female' ? 'selected' : '' }}>Female</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Course</label>
            <input type="text" name="course" value="{{ $student->course }}" class="form-control" required>
        </div>

        <button class="btn btn-primary">Update Student</button>
    </form>
</div>
@endsection
