<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Patient>
 */
class PatientFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'age' => fake()->numberBetween(5, 80),
            'age_recorded_on' => today(),
            'gender' => fake()->randomElement(Patient::GENDERS),
            'mobile' => fake()->numerify('90000 #####'),
        ];
    }
}
