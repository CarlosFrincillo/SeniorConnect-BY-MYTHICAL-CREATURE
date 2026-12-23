@extends('layouts.app')
@section('title', 'Announcements - SeniorConnect')

@section('content')
<div class="mb-4">
    <h3 class="fw-bolder mb-1">Announcements</h3>
    <p class="text-secondary small mb-0">Latest news, updates, and schedules for Senior Citizens.</p>
</div>

<div class="row g-3">
    @forelse($announcements as $item)
        <div class="col-md-6">
            <div class="sc-card bg-white p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="badge bg-pastel-blue text-primary rounded-pill px-3 py-1">
                        {{ $item->category ?? 'General' }}
                    </span>
                    <small class="text-secondary">
                        {{ $item->created_at?->format('M d, Y') }}
                    </small>
                </div>
                <h5 class="fw-bold mb-2">{{ $item->title }}</h5>
                <p class="text-secondary small mb-2">{{ $item->content }}</p>
                @if($item->event_date)
                    <small class="text-primary fw-semibold">
                        Event Date: {{ \Carbon\Carbon::parse($item->event_date)->format('M d, Y') }}
                    </small>
                @endif
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="sc-card bg-white p-4 text-center text-muted">
                No announcements posted yet.
            </div>
        </div>
    @endforelse
</div>
@endsection