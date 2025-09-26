<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\School>
 */
class SchoolFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->city().' School',
            'emails' => $this->faker->safeEmail(),
            'address' => $this->faker->address(),
            'postcode' => $this->faker->postcode(),
            'telephone' => $this->faker->phoneNumber(),
            'website' => $this->faker->url(),
            'local_authority' => $this->faker->city(),
            'type' => $this->faker->randomElement(\App\Models\School\Type::cases()),
            'sector' => $this->faker->randomElement(\App\Models\School\Sector::cases()),
            'medium' => $this->faker->randomElement(\App\Models\School\Medium::cases()),
            'aln' => $this->faker->boolean(0.1),
            'status' => 'Active',
            'subscribed' => false,
            'school_number' => $this->faker->unique()->randomNumber(6),
        ];
    }
}
