@extends('layouts.app')
@section('title', 'Manage Requests - Admin')

@section('content')
<div class="sc-card bg-white p-4">
    <h4 class="fw-bolder mb-3">Manage All Senior Requests</h4>

    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="text-secondary border-bottom">
                <tr>
                    <th>Senior</th>
                    <th>Title & Details</th>
                    <th>Type</th>
                    <th>Urgency</th>
                    <th>Status</th>
                    <th>Update Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($allRequests as $record)
                    <tr>
                        <td class="fw-bold">{{ $record['user_name'] }}</td>
                        <td>
                            <div class="fw-bold">{{ $record['title'] }}</div>
                            <div class="text-secondary">{{ $record['description'] }}</div>
                        </td>
                        <td>{{ $record['category'] }}</td>
                        <td>{{ $record['priority'] }}</td>
                        <td>
                            <span class="badge rounded-pill {{ in_array($record['status'], ['Approved', 'Completed']) ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }}">
                                {{ $record['status'] }}
                            </span>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.requests.updateStatus', $record['id']) }}" class="d-flex gap-2">
                                @csrf
                                @method('PUT')
                                <select name="status" class="form-select form-select-sm rounded-3">
                                    @foreach(['Pending', 'In Progress', 'Approved', 'Completed'] as $st)
                                        <option value="{{ $st }}" {{ $record['status'] === $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-sc-primary btn-sm px-3">Save</button>
                            </form>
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