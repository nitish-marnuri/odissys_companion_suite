<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Intervention>
 */
class InterventionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'website' => $this->faker->domainName(),
            'description' => $this->faker->paragraph(2),
            'labels' => implode(',', $this->faker->words(3)),
        ];
    }
}
