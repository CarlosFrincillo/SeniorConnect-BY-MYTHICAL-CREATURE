@extends('layouts.app')
@section('title', 'New Request - SeniorConnect')

@section('content')
<div class="sc-card bg-white p-4" style="max-width: 680px;">
    <h4 class="fw-bolder mb-1">New Assistance Request</h4>
    <p class="text-secondary small mb-3">Fill out the form below to submit a new request or appointment.</p>

    <form method="POST" action="{{ route('requests.store') }}">
        @csrf

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label small fw-bold">Full Name</label>
                <input name="full_name" type="text" class="form-control rounded-3" value="{{ old('full_name') }}" placeholder="Enter your full name" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-bold">Senior Citizen ID</label>
                <input name="senior_id" type="text" class="form-control rounded-3" value="{{ old('senior_id') }}" placeholder="e.g. SC-12345" required>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label small fw-bold">Type of Assistance</label>
                <select name="assistance_type" class="form-select rounded-3" required>
                    <option value="">Select type...</option>
                    @foreach(['Food', 'Medical', 'Educational', 'Appointments'] as $type)
                        <option value="{{ $type }}" {{ old('assistance_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-bold">Contact Number</label>
                <input name="contact_number" type="text" class="form-control rounded-3" value="{{ old('contact_number') }}" placeholder="09XX XXX XXXX" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label small fw-bold">Address</label>
            <input name="address" type="text" class="form-control rounded-3" value="{{ old('address') }}" placeholder="Enter your address" required>
        </div>

        <div class="mb-4">
            <label class="form-label small fw-bold">Reason for Request</label>
            <textarea name="reason" rows="3" minlength="5" class="form-control rounded-3" placeholder="Briefly describe what assistance you need..." required>{{ old('reason') }}</textarea>
        </div>

        <button type="submit" class="btn btn-sc-primary px-4">Submit Request</button>
        <a href="{{ route('requests.index') }}" class="btn btn-light rounded-pill px-4 fw-bold">Cancel</a>
    </form>
</div>
@endsection
