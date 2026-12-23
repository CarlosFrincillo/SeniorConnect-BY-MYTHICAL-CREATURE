@extends('layouts.app')
@section('title', 'SeniorConnect - Home')

@section('content')
<div class="container py-4">
    <div class="row align-items-center g-5">
        <div class="col-md-6">
            <h1 class="display-4 fw-bolder">SeniorConnect</h1>
            <h2 class="fw-bolder mt-2 lh-sm">Care Today,<br>Support Tomorrow.</h2>
            <p class="text-secondary mt-3">
                A community-help platform for our beloved senior citizens in Calbayog—making registration, benefits, announcements, complaints, records, and appointments simple and accessible online.
            </p>
            <div class="d-flex gap-3 mt-4">
                <a href="{{ session()->has('logged_user') ? route('dashboard') : route('register') }}" class="btn btn-sc-gold px-4 py-2 shadow-sm">
                    Get Started <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
                <a href="{{ route('services') }}" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-bold">
                    View Benefits
                </a>
            </div>
        </div>

        <div class="col-md-6 text-center">
            <div class="bg-white sc-card p-5 d-inline-block">
                <i class="fa-solid fa-people-group display-1 text-primary mb-3"></i>
                <h5 class="fw-bold mb-1">Calbayog Senior Community</h5>
                <small class="text-muted">Skip long waiting lines—access services from home</small>
            </div>
        </div>
    </div>

    <div id="about" class="bg-white sc-card p-4 mt-5">
        <div class="row text-center text-md-start g-4">
            <div class="col-md-4 d-flex align-items-center justify-content-center gap-3">
                <div class="rounded-4 bg-pastel-blue p-3 text-primary fs-4"><i class="fa-solid fa-users"></i></div>
                <div class="fw-bolder lh-sm">Community<br>Support</div>
            </div>
            <div class="col-md-4 d-flex align-items-center justify-content-center gap-3">
                <div class="rounded-4 bg-pastel-blue p-3 text-primary fs-4"><i class="fa-solid fa-shield-halved"></i></div>
                <div class="fw-bolder lh-sm">Trusted &<br>Secure</div>
            </div>
            <div class="col-md-4 d-flex align-items-center justify-content-center gap-3">
                <div class="rounded-4 bg-pastel-peach p-3 text-danger fs-4"><i class="fa-solid fa-heart"></i></div>
                <div class="fw-bolder lh-sm">A More Caring<br>Calbayog</div>
            </div>
        </div>
    </div>

    {{-- Announcements Section --}}
    <div id="announcements" class="mt-5">
        <h3 class="fw-bolder mb-3">Latest Announcements</h3>

        @forelse($announcements as $announcement)
            <div class="bg-white sc-card p-4 mb-3">
                <h5 class="fw-bold mb-2">{{ $announcement->title }}</h5>
                <p class="text-secondary mb-2">{{ $announcement->body ?? $announcement->content }}</p>
                <small class="text-muted">
                    <i class="fa-regular fa-clock me-1"></i>
                    Posted {{ $announcement->created_at->diffForHumans() }}
                </small>
            </div>
        @empty
            <div class="bg-white sc-card p-4 text-center text-muted">
                No announcements yet.
            </div>
        @endforelse
    </div>
</div>
@endsection
