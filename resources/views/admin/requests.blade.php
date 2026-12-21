@extends('layouts.app')
@section('title', 'Admin Dashboard - SeniorConnect')

@section('content')
<div class="mb-4">
    <h3 class="fw-bolder mb-1">Admin Dashboard</h3>
    <p class="text-secondary small mb-0">Manage senior citizen assistance requests and announcements.</p>
</div>

<div class="row g-3 mb-4 text-center">
    <div class="col-6 col-lg-3">
        <div class="sc-card bg-pastel-blue p-3">
            <h3 class="fw-bolder mb-0">{{ $stats['seniors'] ?? 0 }}</h3>
            <small class="text-secondary fw-bold">Registered Seniors</small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="sc-card bg-pastel-yellow p-3">
            <h3 class="fw-bolder mb-0">{{ $stats['pending'] ?? 0 }}</h3>
            <small class="text-secondary fw-bold">Pending Requests</small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="sc-card bg-pastel-green p-3">
            <h3 class="fw-bolder mb-0">{{ $stats['approved'] ?? 0 }}</h3>
            <small class="text-secondary fw-bold">Approved Requests</small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="sc-card bg-pastel-purple p-3">
            <h3 class="fw-bolder mb-0">{{ $stats['appointments'] ?? 0 }}</h3>
            <small class="text-secondary fw-bold">Appointments</small>
        </div>
    </div>
</div>

<div class="sc-card bg-white p-4 mb-4">
    <h5 class="fw-bolder mb-3">All Assistance Requests</h5>

    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="text-secondary border-bottom">
                <tr>
                    <th>Senior & ID</th>
                    <th>Type</th>
                    <th>Contact & Address</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $record)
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
                        <td>
                            <div>{{ $record['contact_number'] }}</div>
                            <small class="text-secondary">{{ $record['address'] }}</small>
                        </td>
                        <td>{{ $record['reason'] }}</td>
                        <td>
                            <span class="badge rounded-pill {{ $badge }}">{{ $record['status'] }}</span>
                            <div class="text-secondary" style="font-size: 11px;">{{ $record['date'] ?? '' }}</div>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.requests.updateStatus', $record['id']) }}" class="d-flex gap-1">
                                @csrf
                                @method('PUT')
                                <select name="status" class="form-select form-select-sm rounded-3">
                                    @foreach(['Pending', 'Approved', 'Rejected'] as $st)
                                        <option value="{{ $st }}" {{ ($record['status'] ?? 'Pending') === $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-sc-primary btn-sm px-3">Save</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No requests submitted yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(Route::has('admin.announcements.store'))
<div class="sc-card bg-white p-4">
    <h5 class="fw-bolder mb-3">Post Announcement</h5>
    <form method="POST" action="{{ route('admin.announcements.store') }}">
        @csrf
        <input name="title" class="form-control form-control-sm rounded-3 mb-2" placeholder="Announcement title" required>
        <textarea name="body" rows="2" class="form-control form-control-sm rounded-3 mb-3" placeholder="Message for seniors..." required></textarea>
        <button class="btn btn-sc-primary btn-sm px-4">Publish</button>
    </form>
</div>
@endif
@endsection
