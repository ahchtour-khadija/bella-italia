@extends('admin.layouts.app')

@section('page-title', 'Reservations')
@section('page-subtitle', 'Manage all bookings')


@section('content')
<div class="admin-card p-4">
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Guests</th>
                    <th>Status</th>
                    <th width="220">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reservations as $reservation)
                    <tr>
                        <td>
                            <strong>{{ $reservation->name }}</strong><br>
                            <small class="text-muted">{{ $reservation->phone ?? 'No phone' }}</small>
                        </td>
                        <td>{{ $reservation->reservation_date->format('Y-m-d') }}</td>
                        <td>{{ $reservation->reservation_time }}</td>
                        <td>{{ $reservation->guests }}</td>
                        <td>
                            @if($reservation->status === 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($reservation->status === 'accepted' || $reservation->status === 'confirmed')
                                <span class="badge bg-success">Accepted</span>
                            @elseif($reservation->status === 'rejected' || $reservation->status === 'cancelled')
                                <span class="badge bg-danger">Rejected</span>
                            @else
                                <span class="badge bg-secondary">{{ ucfirst($reservation->status) }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.reservations.show', $reservation) }}" class="btn btn-sm btn-soft">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $reservations->links() }}
    </div>
</div>
@endsection