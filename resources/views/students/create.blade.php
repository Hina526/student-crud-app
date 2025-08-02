@extends('layout')

@section('content')
<div class="container mt-4">
    <h2>Add New Student</h2>
    <a href="{{ route('students.index') }}" class="btn btn-secondary mb-3">← Back</a>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>CNIC</label>
            <input type="text" name="cnic" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Gender</label>
            <select name="gender" class="form-control" required>
                <option value="">-- Select --</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Course</label>
            <input type="text" name="course" class="form-control" required>
        </div>

        <button class="btn btn-success">Save Student</button>
    </form>
</div>
@endsection
