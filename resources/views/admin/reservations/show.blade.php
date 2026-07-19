@extends('admin.layouts.app')

@section('page-title', 'Reservation Details')
@section('page-subtitle', 'View and manage reservation #' . $reservation->id)

@section('page-actions')
    <a href="{{ route('admin.reservations.index') }}" class="btn btn-soft">
        <i class="bi bi-arrow-left me-1"></i>Back to Reservations
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="admin-card p-4">
            <div class="row g-4">
                <!-- Customer Info -->
                <div class="col-md-6">
                    <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                        <i class="bi bi-person me-1"></i>Customer Information
                    </h6>
                    <div class="mb-3">
                        <label class="text-muted small text-uppercase fw-bold d-block">Name</label>
                        <p class="fw-bold mb-0">{{ $reservation->name }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small text-uppercase fw-bold d-block">Email</label>
                        <p class="mb-0">{{ $reservation->email ?? '-' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small text-uppercase fw-bold d-block">Phone</label>
                        <p class="mb-0">{{ $reservation->phone }}</p>
                    </div>
                </div>

                <!-- Reservation Info -->
                <div class="col-md-6">
                    <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                        <i class="bi bi-calendar-check me-1"></i>Reservation Details
                    </h6>
                    <div class="mb-3">
                        <label class="text-muted small text-uppercase fw-bold d-block">Date</label>
                        <p class="mb-0">{{ $reservation->reservation_date->format('l, F j, Y') }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small text-uppercase fw-bold d-block">Time</label>
                        <p class="mb-0">{{ $reservation->reservation_time }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small text-uppercase fw-bold d-block">Guests</label>
                        <p class="mb-0">{{ $reservation->guests }} {{ $reservation->guests > 1 ? 'guests' : 'guest' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small text-uppercase fw-bold d-block">Status</label>
                        <div>
                            @if($reservation->status === 'pending')
                                <span class="badge bg-warning text-dark" style="font-size: 0.9rem; padding: 0.5rem 1.2rem;">Pending</span>
                            @elseif($reservation->status === 'accepted' || $reservation->status === 'confirmed')
                                <span class="badge bg-success" style="font-size: 0.9rem; padding: 0.5rem 1.2rem;">Accepted</span>
                            @elseif($reservation->status === 'rejected' || $reservation->status === 'cancelled')
                                <span class="badge bg-danger" style="font-size: 0.9rem; padding: 0.5rem 1.2rem;">Rejected</span>
                            @else
                                <span class="badge bg-secondary" style="font-size: 0.9rem; padding: 0.5rem 1.2rem;">{{ ucfirst($reservation->status) }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Message -->
                <div class="col-12">
                    <hr class="my-2">
                    <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                        <i class="bi bi-chat me-1"></i>Message / Special Requests
                    </h6>
                    <div class="p-3" style="background: var(--surface-2); border-radius: var(--radius-md);">
                        <p class="mb-0">{{ $reservation->message ?? 'No message provided.' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar - Actions -->
    <div class="col-lg-4">
        <div class="admin-card p-4">
            <h6 class="fw-bold mb-3">Quick Actions</h6>

            <!-- Status Update Buttons -->
            @if($reservation->status === 'pending')
                <div class="d-grid gap-2 mb-3">
                    <form action="{{ route('admin.reservations.accept', $reservation) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="btn btn-success w-100">
                            <i class="bi bi-check-circle me-1"></i>Accept Reservation
                        </button>
                    </form>

                    <form action="{{ route('admin.reservations.reject', $reservation) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="btn btn-danger w-100">
                            <i class="bi bi-x-circle me-1"></i>Reject Reservation
                        </button>
                    </form>
                </div>
            @elseif($reservation->status === 'accepted' || $reservation->status === 'confirmed')
                <div class="alert alert-success mb-3">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    This reservation has been <strong>accepted</strong>.
                </div>
                <div class="d-grid gap-2 mb-3">
                    <form action="{{ route('admin.reservations.reject', $reservation) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="btn btn-danger w-100">
                            <i class="bi bi-x-circle me-1"></i>Reject Reservation
                        </button>
                    </form>
                </div>
            @elseif($reservation->status === 'rejected' || $reservation->status === 'cancelled')
                <div class="alert alert-danger mb-3">
                    <i class="bi bi-x-circle-fill me-1"></i>
                    This reservation has been <strong>rejected</strong>.
                </div>
                <div class="d-grid gap-2 mb-3">
                    <form action="{{ route('admin.reservations.accept', $reservation) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="btn btn-success w-100">
                            <i class="bi bi-check-circle me-1"></i>Accept Reservation
                        </button>
                    </form>
                </div>
            @endif

            <hr>

            <div class="d-grid gap-2">
                <a href="{{ route('admin.reservations.index') }}" class="btn btn-soft">
                    <i class="bi bi-arrow-left me-1"></i>Back to All Reservations
                </a>
            </div>
        </div>

        <!-- Info Card -->
        <div class="admin-card p-4 mt-3">
            <h6 class="fw-bold mb-2"><i class="bi bi-info-circle me-1"></i>Information</h6>
            <p class="text-muted small mb-1">Created: {{ $reservation->created_at->format('M d, Y H:i') }}</p>
            <p class="text-muted small mb-0">Last updated: {{ $reservation->updated_at->format('M d, Y H:i') }}</p>
            <hr>
            <p class="text-muted small mb-0">
                <i class="bi bi-clock me-1"></i>
                @if($reservation->reservation_date->isToday())
                    Today
                @elseif($reservation->reservation_date->isTomorrow())
                    Tomorrow
                @elseif($reservation->reservation_date->isPast())
                    {{ $reservation->reservation_date->diffForHumans() }}
                @else
                    {{ $reservation->reservation_date->diffForHumans() }}
                @endif
            </p>
        </div>
    </div>
</div>
@endsection