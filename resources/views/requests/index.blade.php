@extends('layouts.app')
@section('title', 'My Requests - SeniorConnect')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bolder mb-1">My Assistance Requests</h3>
            <p class="text-secondary small mb-0">Track the status of your submitted requests and appointments.</p>
        </div>
        <a href="{{ route('requests.create') }}" class="btn btn-sc-primary px-4 py-2">
            <i class="fa-solid fa-plus me-1"></i> New Request
        </a>
    </div>

    <div class="sc-card bg-white p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Request</th>
                        <th>Assistance Type</th>
                        <th>Address</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($myRequests as $record)
                        <tr>
                            <td class="fw-bold text-muted">#{{ $record->id }}</td>
                            <td class="fw-semibold">{{ $record->title }}</td>
                            <td>
                                <span class="badge bg-pastel-blue text-primary rounded-pill px-3 py-2">
                                    {{ $record->category }}
                                </span>
                            </td>
                            <td class="text-secondary">{{ $record->location }}</td>
                            <td>
                                @if($record->priority === 'High')
                                    <span class="badge bg-danger-subtle text-danger rounded-pill px-3">{{ $record->priority }}</span>
                                @elseif($record->priority === 'Moderate')
                                    <span class="badge bg-warning-subtle text-dark rounded-pill px-3">{{ $record->priority }}</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">{{ $record->priority }}</span>
                                @endif
                            </td>
                            <td>
                                @if($record->status === 'Approved' || $record->status === 'Completed')
                                    <span class="badge bg-success rounded-pill px-3">{{ $record->status }}</span>
                                @elseif($record->status === 'Rejected')
                                    <span class="badge bg-danger rounded-pill px-3">{{ $record->status }}</span>
                                @else
                                    <span class="badge bg-warning text-dark rounded-pill px-3">{{ $record->status }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if($record->status === 'Pending')
                                    <a href="{{ route('requests.edit', $record->id) }}" class="btn btn-sc-gold btn-sm px-3 me-1">
                                        <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                                    </a>
                                    <form method="POST" class="d-inline"
                                          action="{{ route('requests.destroy', $record->id) }}"
                                          onsubmit="return confirm('Delete this request?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold">
                                            <i class="fa-solid fa-trash me-1"></i> Delete
                                        </button>
                                    </form>
                                @else
                                    <span class="text-secondary small">No available actions</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="fa-regular fa-folder-open fs-3 d-block mb-2"></i>
                                No assistance requests found yet. Click <strong>New Request</strong> to submit one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
