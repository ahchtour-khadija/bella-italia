<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reservation;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        $reservations = [
            [
                'name' => 'Luca Bianchi',
                'email' => 'luca@example.com',
                'phone' => '+212600000001',
                'reservation_date' => now()->addDays(1)->toDateString(),
                'reservation_time' => '19:00:00',
                'guests' => 2,
                'message' => 'Anniversary dinner.',
                'status' => 'pending',
                'admin_notes' => null,
            ],
            [
                'name' => 'Sara Rossi',
                'email' => 'sara@example.com',
                'phone' => '+212600000002',
                'reservation_date' => now()->addDays(2)->toDateString(),
                'reservation_time' => '20:00:00',
                'guests' => 4,
                'message' => 'Window seat please.',
                'status' => 'accepted',
                'admin_notes' => 'Confirmed by admin.',
            ],
            [
                'name' => 'Marco Conti',
                'email' => 'marco@example.com',
                'phone' => '+212600000003',
                'reservation_date' => now()->addDays(3)->toDateString(),
                'reservation_time' => '21:00:00',
                'guests' => 6,
                'message' => 'Birthday celebration.',
                'status' => 'rejected',
                'admin_notes' => 'Fully booked at requested time.',
            ],
            [
                'name' => 'Giulia Ferri',
                'email' => 'giulia@example.com',
                'phone' => '+212600000004',
                'reservation_date' => now()->addDays(4)->toDateString(),
                'reservation_time' => '18:30:00',
                'guests' => 3,
                'message' => 'Vegetarian options needed.',
                'status' => 'pending',
                'admin_notes' => null,
            ],
            [
                'name' => 'Andrea Romano',
                'email' => 'andrea@example.com',
                'phone' => '+212600000005',
                'reservation_date' => now()->addDays(5)->toDateString(),
                'reservation_time' => '19:30:00',
                'guests' => 2,
                'message' => 'Quiet corner table if possible.',
                'status' => 'accepted',
                'admin_notes' => 'Table 6 reserved.',
            ],
        ];

        foreach ($reservations as $reservation) {
            Reservation::create($reservation);
        }
    }
}
