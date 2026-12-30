<?php

namespace Database\Seeders;

use App\Models\YogaClass;
use Illuminate\Database\Seeder;

class YogaClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (YogaClass::query()->exists()) {
            return;
        }

        $classes = [
            [
                'class_name' => 'Sunrise Vinyasa Flow',
                'yoga_style' => 'Vinyasa',
                'instructor' => 'Ananya Sharma',
                'scheduled_at' => today()->setTime(18, 30),
                'duration_minutes' => 60,
                'capacity' => 20,
                'fee' => 500.00,
                'venue' => 'Lotus Studio A',
                'description' => 'Energizing breath-synchronized flow focusing on mobility and core stability.',
            ],
            [
                'class_name' => 'Foundational Hatha Alignment',
                'yoga_style' => 'Hatha',
                'instructor' => 'Rohan Verma',
                'scheduled_at' => now()->addDay()->setTime(7, 0),
                'duration_minutes' => 75,
                'capacity' => 18,
                'fee' => 450.00,
                'venue' => 'Serenity Hall B',
                'description' => 'Mindful posture holds, alignment cues, and pranayama for all levels.',
            ],
            [
                'class_name' => 'Ashtanga Primary Series Lab',
                'yoga_style' => 'Ashtanga',
                'instructor' => 'Meera Nair',
                'scheduled_at' => now()->addDays(2)->setTime(6, 30),
                'duration_minutes' => 90,
                'capacity' => 15,
                'fee' => 700.00,
                'venue' => 'Lotus Studio A',
                'description' => 'Traditional Ashtanga sequence with guided vinyasa transitions and drishti focus.',
            ],
            [
                'class_name' => 'Candlelight Yin & Fascia Release',
                'yoga_style' => 'Yin',
                'instructor' => 'Kavya Iyer',
                'scheduled_at' => now()->addDays(3)->setTime(19, 0),
                'duration_minutes' => 60,
                'capacity' => 16,
                'fee' => 550.00,
                'venue' => 'Garden Pavilion',
                'description' => 'Slow floor-based postures held for 3–5 minutes to release deep connective tissue.',
            ],
            [
                'class_name' => 'Community Restorative Sound Bath',
                'yoga_style' => 'Restorative',
                'instructor' => 'Ananya Sharma',
                'scheduled_at' => now()->addDays(4)->setTime(17, 30),
                'duration_minutes' => 60,
                'capacity' => 25,
                'fee' => 0.00,
                'venue' => 'Rooftop Terrace',
                'description' => 'Prop-supported relaxation open to the community at no charge.',
            ],
            [
                'class_name' => 'Power Core & Arm Balances',
                'yoga_style' => 'Power Yoga',
                'instructor' => 'Vikram Patel',
                'scheduled_at' => now()->addDays(6)->setTime(8, 0),
                'duration_minutes' => 60,
                'capacity' => 20,
                'fee' => 650.00,
                'venue' => 'Lotus Studio A',
                'description' => 'Dynamic heat-building practice focusing on stamina, balance, and strength.',
            ],
            [
                'class_name' => 'Kundalini Breath & Awakening',
                'yoga_style' => 'Kundalini',
                'instructor' => 'Meera Nair',
                'scheduled_at' => now()->addDays(8)->setTime(7, 30),
                'duration_minutes' => 75,
                'capacity' => 22,
                'fee' => 600.00,
                'venue' => 'Online - Live Stream',
                'description' => 'Guided kriyas, rhythmic breathwork, and mantra meditation.',
            ],
            [
                'class_name' => 'Weekend Mobility Hatha',
                'yoga_style' => 'Hatha',
                'instructor' => 'Rohan Verma',
                'scheduled_at' => now()->subDays(2)->setTime(9, 0),
                'duration_minutes' => 60,
                'capacity' => 18,
                'fee' => 450.00,
                'venue' => 'Serenity Hall B',
                'description' => 'Completed weekend session targeting hip and shoulder mobility.',
            ],
        ];

        foreach ($classes as $classData) {
            YogaClass::create($classData);
        }
    }
}
