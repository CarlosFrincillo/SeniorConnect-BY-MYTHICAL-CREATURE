@extends('layouts.app')
@section('title', 'Login - SeniorConnect')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-5">
        <div class="sc-card bg-white p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="sc-logo-icon mb-2" style="width:48px;height:48px;"><i class="fa-solid fa-hand-holding-heart fs-5"></i></span>
                <h4 class="fw-bolder mb-1">Login to SeniorConnect</h4>
                <p class="text-secondary small mb-0">Enter your registered credentials.</p>
            </div>

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold">Email</label>
                    <input name="email" type="email" placeholder="Enter your email" class="form-control rounded-3" value="{{ old('email') }}" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Password</label>
                    <input name="password" type="password" placeholder="Enter your password" class="form-control rounded-3" required>
                </div>
                <button class="btn btn-sc-primary w-100 py-2">Login</button>
            </form>

            <p class="mt-3 mb-0 text-center small">
                No account yet? <a href="{{ route('register') }}" class="fw-bold">Register as Senior Citizen</a>
            </p>
        </div>
    </div>
</div>
@endsection
