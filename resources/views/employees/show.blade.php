@extends('layouts.app')

@section('title', $employee->name . ' - Employee Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">Employee Profile</h1>
            <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Back to List</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap align-items-center gap-3 pb-4 mb-4 border-bottom">
                    @if ($employee->profile_photo_url)
                        <img
                            src="{{ $employee->profile_photo_url }}"
                            alt="{{ $employee->name }}"
                            class="rounded-circle object-fit-cover"
                            style="width: 84px; height: 84px;"
                        >
                    @else
                        <div class="avatar-initials fs-3" style="width: 84px; height: 84px;">
                            {{ strtoupper(substr($employee->name, 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <h2 class="h4 mb-1">{{ $employee->name }}</h2>
                        <span class="badge text-bg-secondary">{{ $employee->department->name }}</span>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="small text-muted">Email Address</div>
                        <div class="fw-medium">{{ $employee->email }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted">Phone Number</div>
                        <div class="fw-medium">{{ $employee->phone_number }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted">Date of Birth</div>
                        <div class="fw-medium">{{ $employee->date_of_birth->format('d M Y') }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted">Age</div>
                        <div class="fw-medium">{{ $employee->age }} years</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted">Gender</div>
                        <div class="fw-medium">{{ $employee->gender }}</div>
                    </div>
                    <div class="col-12">
                        <div class="small text-muted">Address</div>
                        <div class="fw-medium">{{ $employee->address }}</div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-primary">Edit</a>
                    <form method="POST" action="{{ route('employees.destroy', $employee) }}"
                          onsubmit="return confirm('Delete {{ addslashes($employee->name) }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
