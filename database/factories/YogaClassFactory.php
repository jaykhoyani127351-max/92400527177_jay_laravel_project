<?php

namespace Database\Factories;

use App\Models\YogaClass;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<YogaClass>
 */
class YogaClassFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $style = $this->faker->randomElement(YogaClass::STYLES);

        return [
            'class_name' => $this->faker->randomElement([
                'Sunrise Flow',
                'Evening Unwind',
                'Core & Balance',
                'Mindful Breathwork',
                'Deep Stretch',
                'Strength & Flexibility',
            ]).' '.$style,
            'yoga_style' => $style,
            'instructor' => $this->faker->name(),
            'scheduled_at' => now()->addDays($this->faker->numberBetween(1, 14))->setTime($this->faker->numberBetween(6, 19), 0),
            'duration_minutes' => $this->faker->randomElement([45, 60, 75, 90]),
            'capacity' => $this->faker->numberBetween(10, 30),
            'fee' => $this->faker->randomElement([0, 350, 500, 650, 800]),
            'venue' => $this->faker->randomElement([
                'Lotus Studio A',
                'Serenity Hall B',
                'Garden Pavilion',
                'Rooftop Terrace',
            ]),
            'description' => $this->faker->sentence(14),
        ];
    }
}
