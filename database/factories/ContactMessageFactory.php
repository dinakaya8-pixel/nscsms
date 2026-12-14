<?php

namespace Database\Factories;

use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactMessage>
 */
class ContactMessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sender_name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'student_type' => fake()->randomElement(['college', 'basic_education', 'prospective']),
            'id_number' => fake()->numerify('2026-#####'),
            'year_level' => fake()->randomElement(['1st Year', '2nd Year', '3rd Year', '4th Year', 'N/A']),
            'course' => fake()->randomElement(['BSIT', 'BSBA', 'BSED', 'BSCRIM', 'N/A']),
            'subject' => fake()->randomElement(['admissions', 'registrar', 'accounting', 'osa', 'president']),
            'message' => fake()->paragraph(),
            'duplicate_hash' => fake()->unique()->sha256(),
            'duplicate_window' => intdiv(now()->timestamp, 600),
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
        ];
    }
}
