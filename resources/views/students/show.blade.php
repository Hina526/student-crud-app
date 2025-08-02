@extends('layout')

@section('content')
<div class="container mt-4">
    <h2>Student Details</h2>
    <a href="{{ route('students.index') }}" class="btn btn-secondary mb-3">← Back</a>

    <div class="card">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $student->id }}</p>
            <p><strong>Name:</strong> {{ $student->name }}</p>
            <p><strong>CNIC:</strong> {{ $student->cnic }}</p>
            <p><strong>Gender:</strong> {{ $student->gender }}</p>
            <p><strong>Course:</strong> {{ $student->course }}</p>
        </div>
    </div>
</div>
@endsection
