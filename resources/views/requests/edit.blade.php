@extends('layouts.app')
@section('title', 'Edit Request - SeniorConnect')

@section('content')
<div class="sc-card bg-white p-4" style="max-width: 680px;">
    <h4 class="fw-bolder mb-1">Edit Assistance Request</h4>
    <p class="text-secondary small mb-3">Update the details for Request #{{ $record['id'] }}.</p>

    <form method="POST" action="{{ route('requests.update', $record['id']) }}">
        @csrf
        @method('PUT')
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label small fw-bold">Full Name</label>
                <input name="full_name" type="text" class="form-control rounded-3" value="{{ old('full_name', $record['full_name']) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-bold">Senior Citizen ID</label>
                <input name="senior_id" type="text" class="form-control rounded-3" value="{{ old('senior_id', $record['senior_id']) }}" required>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label small fw-bold">Type of Assistance</label>
                <select name="assistance_type" class="form-select rounded-3" required>
                    @foreach(['Food', 'Medical', 'Educational', 'Appointments', 'Complaint', 'Record Update'] as $type)
                        <option value="{{ $type }}" {{ old('assistance_type', $record['assistance_type']) === $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-bold">Contact Number</label>
                <input name="contact_number" type="text" class="form-control rounded-3" value="{{ old('contact_number', $record['contact_number']) }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label small fw-bold">Address</label>
            <input name="address" type="text" class="form-control rounded-3" value="{{ old('address', $record['address']) }}" required>
        </div>

        <div class="mb-4">
            <label class="form-label small fw-bold">Reason for Request</label>
            <textarea name="reason" rows="3" minlength="5" class="form-control rounded-3" required>{{ old('reason', $record['reason']) }}</textarea>
        </div>

        <button type="submit" class="btn btn-sc-primary px-4">Update Request</button>
        <a href="{{ route('requests.index') }}" class="btn btn-light rounded-pill px-4 fw-bold">Cancel</a>
    </form>
</div>
@endsection
