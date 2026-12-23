@extends('layouts.app')

@section('title', 'Departments - Employee Management')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 mb-0">Departments</h1>
        <p class="text-muted small mb-0">Manage organization departments</p>
    </div>
    <a href="{{ route('departments.create') }}" class="btn btn-primary">
        + Add Department
    </a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('departments.index') }}" class="row g-2 align-items-end">
            <div class="col-md-9">
                <label for="search" class="form-label small text-muted mb-1">Search</label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ $search }}"
                    class="form-control"
                    placeholder="Search department name or description..."
                >
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark flex-grow-1">Search</button>
                @if ($search !== '')
                    <a href="{{ route('departments.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                    <th>Department Name</th>
                    <th>Description</th>
                    <th>Employees</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($departments as $department)
                    <tr>
                        <td class="fw-semibold">{{ $department->name }}</td>
                        <td class="text-muted">{{ $department->description ?: '—' }}</td>
                        <td>
                            <span class="badge text-bg-light border text-dark">
                                {{ $department->employees_count }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('departments.edit', $department) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form method="POST" action="{{ route('departments.destroy', $department) }}"
                                      onsubmit="return confirm('Delete {{ addslashes($department->name) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">
                            No departments found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($departments->hasPages())
        <div class="card-footer bg-white">
            {{ $departments->links() }}
        </div>
    @endif
</div>
@endsection
