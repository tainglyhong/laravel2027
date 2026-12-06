@extends('layouts.student-dashboard')

@section('title', 'Students')

@section('content')

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center
        flex-wrap gap-3 mb-4">

        <div>
            <h1 class="page-title">Students</h1>
            <p class="page-description">
                Manage your student records.
            </p>
        </div>

        <a href="{{ route('students.create') }}"
            class="btn btn-primary">

            <i class="bi bi-plus-lg me-2"></i>
            Add Student

        </a>

    </div>

    <!-- Student Table -->
    <div class="dashboard-card">

        <div class="dashboard-card-header">

            <div class="d-flex justify-content-between
                align-items-center flex-wrap gap-3">

                <div>
                    <h5>All Students</h5>
                    <small class="text-muted">
                        View and manage student information.
                    </small>
                </div>

                <!-- Search -->
                <div class="search-box">
                    <i class="bi bi-search"></i>

                    <input type="search"
                        id="studentSearch"
                        aria-label="Search students"
                        placeholder="Search students...">
                </div>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table student-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student</th>
                        <th>Age</th>
                        <th>Major</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($students as $student)

                        <tr class="student-row">

                            <td>#{{ $student->id }}</td>

                            <!-- Student Name and Email -->
                            <td>

                                <div class="d-flex align-items-center gap-3">

                                    <div class="student-avatar">
                                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($student->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <div class="student-name">
                                            {{ $student->name }}
                                        </div>

                                        <div class="student-email">
                                            {{ $student->email }}
                                        </div>
                                    </div>

                                </div>

                            </td>

                            <td>{{ $student->age }}</td>

                            <td>
                                <span class="major-label">
                                    {{ $student->major }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td>

                                <div class="d-flex justify-content-end gap-2">

                                    <!-- Show -->
                                    <a href="{{ route('students.show', $student->id) }}"
                                        class="action-btn action-view"
                                        aria-label="View Student"
                                        title="View Student">

                                        <i class="bi bi-eye"></i>

                                    </a>

                                    <!-- Edit -->
                                    <a href="{{ route('students.edit', $student->id) }}"
                                        class="action-btn action-edit"
                                        aria-label="Edit Student"
                                        title="Edit Student">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>

                                    <!-- Delete -->
                                    <form
                                        action="{{ route('students.destroy', $student->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this student?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="action-btn action-delete"
                                            aria-label="Delete Student"
                                            title="Delete Student">

                                            <i class="bi bi-trash3"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center py-5">

                                <i class="bi bi-people fs-1 text-muted"></i>

                                <h6 class="mt-3">No students found</h6>

                                <p class="text-muted">
                                    Register your first student.
                                </p>

                                <a href="{{ route('students.create') }}"
                                    class="btn btn-primary">
                                    Add Student
                                </a>

                            </td>
                        </tr>

                    @endforelse

                    <!-- No Search Results -->
                    <tr id="noSearchResult" class="d-none">
                        <td colspan="5" class="text-center py-5">
                            No matching students found.
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        <!-- Table Footer -->
        <div class="p-3 border-top">
            <small class="text-muted" id="studentCount">
                Showing {{ $students->count() }}
                of {{ $students->count() }} students
            </small>
        </div>

    </div>

@endsection


@push('scripts')

    <script>
        const searchInput = document.getElementById('studentSearch');
        const rows = document.querySelectorAll('.student-row');
        const noResult = document.getElementById('noSearchResult');
        const studentCount = document.getElementById('studentCount');

        searchInput.addEventListener('input', function () {

            const keyword = this.value.toLowerCase().trim();

            let visibleCount = 0;

            rows.forEach(function (row) {

                const text = row.textContent.toLowerCase();
                const isMatch = text.includes(keyword);

                row.classList.toggle('d-none', !isMatch);

                if (isMatch) {
                    visibleCount++;
                }

            });

            noResult.classList.toggle(
                'd-none',
                visibleCount > 0 || rows.length === 0
            );

            studentCount.textContent =
                `Showing ${visibleCount} of ${rows.length} students`;

        });
    </script>

@endpush