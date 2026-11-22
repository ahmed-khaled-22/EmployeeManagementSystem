<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
        'department_id' => Department::factory(),
        'company_id' => fn (array $attributes) => Department::find($attributes['department_id'])->company_id,
        'name' => fake()->name(),
        'email' => fake()->unique()->safeEmail(),
        'mobile' => fake()->randomElement(['010', '011', '012', '015']) . fake()->numerify('########'),
        'address' => fake()->address(),
        'designation' => fake()->jobTitle(),
        'status' => fake()->randomElement([
            'application_received',
            'interview_scheduled',
            'hired',
            'not_accepted',
        ]),
        'hired_on' => fn (array $attributes) => $attributes['status'] === 'hired'
            ? fake()->dateTimeBetween('-3 years', '-1 week')
            : null,
    ];
    }
}
