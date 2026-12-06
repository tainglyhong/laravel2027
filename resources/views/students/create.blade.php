@extends('layouts.student-dashboard')

@section('title', 'Register Student')

@section('content')

    <!-- Page Header -->
    <div class="mb-4">
        <h1 class="page-title">Register Student</h1>
        <p class="page-description">
            Enter the information to register a new student.
        </p>
    </div>

    <!-- Student Form -->
    <div class="card shadow-sm" style="max-width: 750px;">

        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-person-plus me-2"></i>
                Student Information
            </h5>
        </div>

        <div class="card-body">

            <form action="{{ route('students.store') }}" method="POST">

                @csrf

                <!-- Name -->
                <div class="mb-3">

                    <label for="name" class="form-label">
                        Full Name
                    </label>

                    <input type="text"
                        id="name"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="Enter student name"
                        value="{{ old('name') }}">

                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <!-- Email -->
                <div class="mb-3">

                    <label for="email" class="form-label">
                        Email Address
                    </label>

                    <input type="email"
                        id="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="student@example.com"
                        value="{{ old('email') }}">

                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <!-- Age -->
                <div class="mb-3">

                    <label for="age" class="form-label">
                        Age
                    </label>

                    <input type="number"
                        id="age"
                        name="age"
                        class="form-control @error('age') is-invalid @enderror"
                        placeholder="Enter student age"
                        value="{{ old('age') }}">

                    @error('age')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <!-- Major -->
                <div class="mb-3">

                    <label for="major" class="form-label">
                        Major
                    </label>

                    <input type="text"
                        id="major"
                        name="major"
                        class="form-control @error('major') is-invalid @enderror"
                        placeholder="Enter student major"
                        value="{{ old('major') }}">

                    @error('major')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <hr>

                <!-- Buttons -->
                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('students.index') }}"
                        class="btn btn-outline-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>
                        Save Student
                    </button>

                </div>

            </form>

        </div>

    </div>

@endsection