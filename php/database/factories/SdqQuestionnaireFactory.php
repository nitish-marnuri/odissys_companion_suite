<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ScwsQuestionnaire>
 */
class SdqQuestionnaireFactory extends Factory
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

        for ($i = 1; $i <= 25; $i++) {
            $definition["answer_{$i}"] = $this->faker->numberBetween(1, 3);
        }

        $definition['answer_26'] = $this->faker->numberBetween(2, 4);

        for ($i = 27; $i <= 32; $i++) {
            $definition["answer_{$i}"] = $this->faker->numberBetween(1, 4);
        }

        return $definition;
    }
}
