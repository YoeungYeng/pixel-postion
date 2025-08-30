<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Jobs>
 */
class JobsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->jobTitle(),
            'salary' => $this->faker->numberBetween(2000, 10000),
            'location' => $this->faker->city(),
            'schedule' => "Full Time",
            'url' => $this->faker->url(),          // ✅ add this
            'featured' => $this->faker->boolean(),
            'employee_id' => Employee::factory(),  // create associated employee
        ];
    }
}
