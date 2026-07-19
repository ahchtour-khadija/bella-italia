@extends('admin.layouts.app')

@section('content')


<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card text-center">
            <div class="stat-label">Total Users</div>
            <div class="stat-value">{{ $stats['users'] }}</div>
            <small class="text-muted">Registered accounts</small>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card text-center">
            <div class="stat-label">Categories</div>
            <div class="stat-value">{{ $stats['categories'] }}</div>
            <small class="text-muted">Menu categories</small>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card text-center">
            <div class="stat-label">Dishes</div>
            <div class="stat-value">{{ $stats['dishes'] }}</div>
            <small class="text-muted">All dishes</small>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card text-center">
            <div class="stat-label">Reservations</div>
            <div class="stat-value">{{ $stats['reservations'] }}</div>
            <small class="text-muted">All bookings</small>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="admin-card p-4 text-center">
            <h2 class="section-title mb-3">Reservation Overview</h2>

            <div class="circle-wrap">
                <div class="circle-inner">
                    <div class="circle-total">{{ $stats['reservations'] }}</div>
                    <div class="circle-sub">Total Reservations</div>
                </div>
            </div>

            <div class="status-grid">
                <div class="status-pill pill-pending">
                    <div class="count">{{ $stats['pending_reservations'] }}</div>
                    <div class="label">Pending</div>
                </div>

                <div class="status-pill pill-accepted">
                    <div class="count">{{ $stats['accepted_reservations'] }}</div>
                    <div class="label">Accepted</div>
                </div>

                <div class="status-pill pill-rejected">
                    <div class="count">{{ $stats['rejected_reservations'] }}</div>
                    <div class="label">Rejected</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title mb-0">Recent Reservations</h2>
                <a href="{{ route('admin.reservations.index') }}" class="btn btn-outline-brand btn-sm">View All</a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Date</th>
                            <th>Guests</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentReservations as $reservation)
                            <tr>
                                <td>
                                    <strong>{{ $reservation->name }}</strong><br>
                                    <small class="text-muted">{{ $reservation->phone }}</small>
                                </td>
                                <td>
                                    {{ $reservation->reservation_date->format('Y-m-d') }}<br>
                                    <small class="text-muted">{{ $reservation->reservation_time }}</small>
                                </td>
                                <td>{{ $reservation->guests }}</td>
                                <td>
                                    @if($reservation->status === 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif($reservation->status === 'accepted')
                                        <span class="badge bg-success">Accepted</span>
                                    @else
                                        <span class="badge bg-danger">Rejected</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    No reservations yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-card p-4 h-100">
            <h2 class="section-title">Quick Actions</h2>

            <div class="d-grid gap-2">
                <a href="{{ route('admin.dishes.create') }}" class="btn btn-brand">Add Dish</a>
                <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-brand">Add Category</a>
                <a href="{{ route('admin.reservations.index') }}" class="btn btn-outline-brand">Manage Reservations</a>
                <a href="{{ route('admin.users.create') }}" class="btn btn-outline-brand">Add User</a>
                <a href="{{ route('admin.roles.create') }}" class="btn btn-outline-brand">Add Role</a>
            </div>

            <hr class="my-4">

            <div class="tip-box">
                <h6><i class="bi bi-lightbulb me-2"></i>Dashboard Tip</h6>
                <p>
                    Keep reservations updated daily so customers receive fast confirmation.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection