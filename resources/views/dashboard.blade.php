@extends('layouts.app')
@section('title', 'Dashboard - SeniorConnect')

@section('content')
<div class="sc-card bg-pastel-blue p-4 mb-4">
    <h3 class="fw-bolder mb-1">Welcome back, {{ session('logged_user.name') }}!</h3>
    <p class="text-secondary small fw-semibold mb-0">Stay connected. Access benefits, schedule visits, or update your record online.</p>
</div>

<div class="row g-3 mb-4 text-center">
    <div class="col-sm-6">
        <a href="{{ route('requests.create') }}" class="text-decoration-none">
            <div class="sc-card bg-pastel-blue p-4 h-100">
                <i class="fa-solid fa-hand-holding-heart fs-2 text-primary mb-2"></i>
                <h6 class="fw-bolder text-dark mb-1">Request Assistance / Schedule</h6>
                <small class="text-secondary">Apply for benefits, book a visit, or file a complaint</small>
            </div>
        </a>
    </div>
    <div class="col-sm-6">
        <a href="{{ route('requests.index') }}" class="text-decoration-none">
            <div class="sc-card bg-pastel-green p-4 h-100">
                <i class="fa-solid fa-list-check fs-2 text-success mb-2"></i>
                <h6 class="fw-bolder text-dark mb-1">My Requests ({{ $total }})</h6>
                <small class="text-secondary">Pending: {{ $pending ?? 0 }} | Approved: {{ $approved ?? 0 }}</small>
            </div>
        </a>
    </div>
    <div class="col-sm-6">
        <a href="{{ route('services') }}" class="text-decoration-none">
            <div class="sc-card bg-pastel-yellow p-4 h-100">
                <i class="fa-solid fa-circle-info fs-2 text-warning mb-2"></i>
                <h6 class="fw-bolder text-dark mb-1">Benefits Information</h6>
                <small class="text-secondary">See available Calbayog senior programs</small>
            </div>
        </a>
    </div>
    <div class="col-sm-6">
        <a href="{{ route('profile') }}" class="text-decoration-none">
            <div class="sc-card bg-pastel-purple p-4 h-100">
                <i class="fa-solid fa-id-card fs-2 text-primary mb-2"></i>
                <h6 class="fw-bolder text-dark mb-1">Update My Record</h6>
                <small class="text-secondary">Edit your Senior ID, contact, and address</small>
            </div>
        </a>
    </div>
</div>

<div class="sc-card bg-white p-4">
    <h5 class="fw-bolder mb-3"><i class="fa-solid fa-bullhorn text-warning me-2"></i>Announcements</h5>
    @forelse($announcements ?? [] as $notice)
        <div class="p-3 rounded-4 bg-pastel-yellow mb-2">
            <div class="d-flex justify-content-between">
                <strong class="small">{{ $notice['title'] }}</strong>
                <small class="text-secondary">{{ $notice['date'] }}</small>
            </div>
            <div class="small text-secondary mt-1">{{ $notice['body'] }}</div>
        </div>
    @empty
        <p class="text-muted small mb-0">No announcements right now.</p>
    @endforelse
</div>
@endsection
