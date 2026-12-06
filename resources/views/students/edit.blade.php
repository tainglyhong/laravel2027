@extends('layouts.student-dashboard')

@section('title', 'Edit Student')

@section('content')

    <!-- Page Header -->
    <div class="mb-4">

        <h1 class="page-title">Edit Student</h1>

        <p class="page-description">
            Update existing student information.
        </p>

    </div>

    <!-- Edit Form -->
    <div class="card shadow-sm" style="max-width: 750px;">

        <div class="card-header">

            <div class="d-flex align-items-center gap-3">

                <div class="student-avatar">
                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($student->name, 0, 1)) }}
                </div>

                <div>

                    <h6 class="mb-1">
                        {{ $student->name }}
                    </h6>

                    <small class="text-muted">
                        Editing student #{{ $student->id }}
                    </small>

                </div>

            </div>

        </div>

        <div class="card-body">

            <form
                action="{{ route('students.update', $student->id) }}"
                method="POST">

                @csrf
                @method('PUT')

                <!-- Name -->
                <div class="mb-3">

                    <label for="name" class="form-label">
                        Full Name
                    </label>

                    <input type="text"
                        id="name"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $student->name) }}">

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
                        value="{{ old('email', $student->email) }}">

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
                        value="{{ old('age', $student->age) }}">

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
                        value="{{ old('major', $student->major) }}">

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
                        Update Student

                    </button>

                </div>

            </form>

        </div>

    </div>

@endsection