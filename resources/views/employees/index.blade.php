@extends('layouts.app')

@section('title', 'Employees - Employee Management')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 mb-0">Employees</h1>
        <p class="text-muted small mb-0">Manage employee records, departments, and profiles</p>
    </div>
    <a href="{{ route('employees.create') }}" class="btn btn-primary">
        + Register Employee
    </a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('employees.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label for="search" class="form-label small text-muted mb-1">Search</label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ $search }}"
                    class="form-control"
                    placeholder="Search by name, email, phone, or department..."
                >
            </div>
            <div class="col-md-4">
                <label for="department_id" class="form-label small text-muted mb-1">Department</label>
                <select id="department_id" name="department_id" class="form-select">
                    <option value="">All Departments</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected((string) $departmentId === (string) $department->id)>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark flex-grow-1">Filter</button>
                @if ($search !== '' || $departmentId)
                    <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Phone Number</th>
                    <th>Age</th>
                    <th>Date of Birth</th>
                    <th>Department</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $employee)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if ($employee->profile_photo_url)
                                    <img src="{{ $employee->profile_photo_url }}" alt="{{ $employee->name }}" class="avatar-circle">
                                @else
                                    <span class="avatar-initials">
                                        {{ strtoupper(substr($employee->name, 0, 1)) }}
                                    </span>
                                @endif
                                <div>
                                    <div class="fw-semibold">{{ $employee->name }}</div>
                                    <div class="small text-muted">{{ $employee->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $employee->phone_number }}</td>
                        <td>{{ $employee->age }} yrs</td>
                        <td>{{ $employee->date_of_birth->format('d M Y') }}</td>
                        <td>
                            <span class="badge text-bg-secondary">{{ $employee->department->name }}</span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-outline-info">View</a>
                                <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form method="POST" action="{{ route('employees.destroy', $employee) }}"
                                      onsubmit="return confirm('Delete {{ addslashes($employee->name) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            No employees found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($employees->hasPages())
        <div class="card-footer bg-white">
            {{ $employees->links() }}
        </div>
    @endif
</div>
@endsection
