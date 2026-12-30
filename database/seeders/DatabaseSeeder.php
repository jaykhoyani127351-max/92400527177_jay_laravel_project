<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use App\Models\YogaClass;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            YogaClassSeeder::class,
        ]);

        User::query()->firstOrCreate(
            ['email' => 'admin@yogaportal.test'],
            [
                'name' => 'Studio Admin',
                'password' => 'password',
                'role' => 'admin',
            ]
        );

        $member = User::query()->firstOrCreate(
            ['email' => 'user@yogaportal.test'],
            [
                'name' => 'Aarav Mehta',
                'password' => 'password',
                'role' => 'user',
            ]
        );

        $upcomingClasses = YogaClass::query()
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->limit(2)
            ->get();

        foreach ($upcomingClasses as $index => $yogaClass) {
            $booking = Booking::query()->firstOrCreate(
                [
                    'yoga_class_id' => $yogaClass->id,
                    'user_id' => $member->id,
                ],
                [
                    'status' => 'confirmed',
                ]
            );

            if (! $booking->payment()->exists()) {
                $isFree = (float) $yogaClass->fee <= 0.0;
                $method = $isFree ? 'free' : ($index === 0 ? 'upi' : 'card');

                Payment::create([
                    'booking_id' => $booking->id,
                    'user_id' => $member->id,
                    'yoga_class_id' => $yogaClass->id,
                    'amount' => $yogaClass->fee,
                    'payment_method' => $method,
                    'payment_status' => 'paid',
                    'transaction_id' => Payment::generateTransactionId(),
                    'payment_details' => match ($method) {
                        'upi' => 'UPI: aarav@okaxis',
                        'card' => 'Card •••• 4242 (08/28)',
                        default => 'Free Community Pass',
                    },
                    'paid_at' => now(),
                ]);
            }
        }
    }
}
