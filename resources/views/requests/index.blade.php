@extends('layouts.app')
@section('title', 'My Requests - SeniorConnect')

@section('content')
<div class="sc-card bg-white p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bolder mb-0">My Requests</h4>
        <a href="{{ route('requests.create') }}" class="btn btn-sc-primary btn-sm px-4">+ New Request</a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="text-secondary border-bottom">
                <tr>
                    <th>Name & ID</th>
                    <th>Type</th>
                    <th>Contact</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($myRequests as $record)
                    @php
                        $badge = match($record['status'] ?? 'Pending') {
                            'Approved' => 'bg-success-subtle text-success',
                            'Rejected' => 'bg-danger-subtle text-danger',
                            default => 'bg-warning-subtle text-warning-emphasis',
                        };
                    @endphp
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $record['full_name'] }}</div>
                            <small class="text-secondary">{{ $record['senior_id'] }}</small>
                        </td>
                        <td>{{ $record['assistance_type'] }}</td>
                        <td>{{ $record['contact_number'] }}</td>
                        <td><span class="badge rounded-pill {{ $badge }}">{{ $record['status'] }}</span></td>
                        <td class="text-secondary">{{ $record['date'] ?? '' }}</td>
                        <td>
                            @if($record['status'] === 'Pending')
                                <a href="{{ route('requests.edit', $record['id']) }}" class="btn btn-warning btn-sm rounded-pill px-3">Edit</a>
                                <form method="POST" action="{{ route('requests.destroy', $record['id']) }}" class="d-inline" onsubmit="return confirm('Delete this request?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm rounded-pill px-3">Delete</button>
                                </form>
                            @else
                                <span class="text-secondary">Processed</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No requests submitted yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection