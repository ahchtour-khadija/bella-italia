<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Dish;
use App\Models\Reservation;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $users = User::count();
        $categories = Category::count();
        $dishes = Dish::count();
        $reservations = Reservation::count();

        $pendingReservations = Reservation::where('status', 'pending')->count();
        $acceptedReservations = Reservation::where('status', 'accepted')->count();
        $rejectedReservations = Reservation::where('status', 'rejected')->count();

        $recentReservations = Reservation::latest()->take(5)->get();

        $stats = [
            'users' => $users,
            'categories' => $categories,
            'dishes' => $dishes,
            'reservations' => $reservations,
            'pending_reservations' => $pendingReservations,
            'accepted_reservations' => $acceptedReservations,
            'rejected_reservations' => $rejectedReservations,
        ];

        return view('admin.dashboard', compact('stats', 'recentReservations'));
    }
}
