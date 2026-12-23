@extends('layouts.app')
@section('title', 'Senior Registration - SeniorConnect')

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-md-7">
        <div class="sc-card bg-white p-4 p-md-5">
            <h4 class="fw-bolder mb-1">Senior Citizen Online Registration</h4>
            <p class="text-secondary small mb-4">Register once to access benefits, appointments, and your record online.</p>

            <form method="POST" action="{{ route('register.submit') }}">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Full Name</label>
                        <input name="name" type="text" class="form-control rounded-3" placeholder="e.g., Juan Dela Cruz" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Senior Citizen ID</label>
                        <input name="senior_id" type="text" class="form-control rounded-3" placeholder="e.g., SC-2026-0142" value="{{ old('senior_id') }}" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Contact Number</label>
                        <input name="contact" type="text" class="form-control rounded-3" placeholder="09XX-XXX-XXXX" value="{{ old('contact') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Email Address</label>
                        <input name="email" type="email" class="form-control rounded-3" placeholder="Enter your email" value="{{ old('email') }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Barangay / Address</label>
                    <input name="address" type="text" class="form-control rounded-3" placeholder="Barangay, Calbayog City" value="{{ old('address') }}" required>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Password</label>
                        <input name="password" type="password" class="form-control rounded-3" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Confirm Password</label>
                        <input name="password_confirmation" type="password" class="form-control rounded-3" required>
                    </div>
                </div>

                <button class="btn btn-sc-primary w-100 py-2">Create Senior Account</button>
            </form>

            <p class="mt-3 mb-0 text-center small">
                Already registered? <a href="{{ route('login') }}" class="fw-bold">Login here</a>
            </p>
        </div>
    </div>
</div>
@endsection
