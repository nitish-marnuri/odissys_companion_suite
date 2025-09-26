<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ScwsQuestionnaire>
 */
class ScwsQuestionnaireFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        $definition = [
            'submitted_by_user_id' => 1,
            'comments' => $this->faker->text(60),
        ];

        for ($i = 1; $i <= 15; $i++) {
            $definition["answer_{$i}"] = $this->faker->numberBetween(1, 5);
        }

        return $definition;
    }
}
