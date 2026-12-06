@extends('layouts.student-dashboard')

@section('title', 'Student Details')

@section('content')

    <!-- Page Header -->
    <div class="mb-4">

        <h1 class="page-title">Student Details</h1>

        <p class="page-description">
            View student information and profile.
        </p>

    </div>

    <!-- Student Profile -->
    <div class="card shadow-sm" style="max-width: 850px;">

        <div class="card-body">

            <!-- Profile Header -->
            <div class="d-flex align-items-center gap-3 mb-4">

                <div class="student-avatar"
                    style="width: 75px; height: 75px; font-size: 30px;">

                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($student->name, 0, 1)) }}

                </div>

                <div>

                    <h4 class="mb-1">
                        {{ $student->name }}
                    </h4>

                    <p class="text-muted mb-2">
                        Student ID: #{{ $student->id }}
                    </p>

                    <span class="major-label">
                        {{ $student->major }}
                    </span>

                </div>

            </div>

            <hr>

            <!-- Student Information -->
            <div class="row g-4 py-3">

                <!-- Name -->
                <div class="col-md-6">

                    <label class="text-muted small">
                        Full Name
                    </label>

                    <p class="fw-semibold mt-1 mb-0">
                        {{ $student->name }}
                    </p>

                </div>

                <!-- Email -->
                <div class="col-md-6">

                    <label class="text-muted small">
                        Email Address
                    </label>

                    <p class="fw-semibold mt-1 mb-0">
                        {{ $student->email }}
                    </p>

                </div>

                <!-- Age -->
                <div class="col-md-6">

                    <label class="text-muted small">
                        Age
                    </label>

                    <p class="fw-semibold mt-1 mb-0">
                        {{ $student->age }} years old
                    </p>

                </div>

                <!-- Major -->
                <div class="col-md-6">

                    <label class="text-muted small">
                        Major
                    </label>

                    <p class="fw-semibold mt-1 mb-0">
                        {{ $student->major }}
                    </p>

                </div>

                <!-- Created Date -->
                <div class="col-md-6">

                    <label class="text-muted small">
                        Created At
                    </label>

                    <p class="fw-semibold mt-1 mb-0">
                        {{ $student->created_at?->format('d M Y, h:i A') ?? '—' }}
                    </p>

                </div>

                <!-- Updated Date -->
                <div class="col-md-6">

                    <label class="text-muted small">
                        Last Updated
                    </label>

                    <p class="fw-semibold mt-1 mb-0">
                        {{ $student->updated_at?->format('d M Y, h:i A') ?? '—' }}
                    </p>

                </div>

            </div>

            <hr>

            <!-- Buttons -->
            <div class="d-flex justify-content-end flex-wrap gap-2">

                <a href="{{ route('students.index') }}"
                    class="btn btn-outline-secondary">

                    <i class="bi bi-arrow-left me-1"></i>
                    Back to Students

                </a>

                <a href="{{ route('students.edit', $student->id) }}"
                    class="btn btn-primary">

                    <i class="bi bi-pencil-square me-1"></i>
                    Edit Student

                </a>

            </div>

        </div>

    </div>

@endsection