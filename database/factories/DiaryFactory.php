<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DiaryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4),
            'content' => $this->faker->paragraphs(3, true),
            'date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'mood' => $this->faker->randomElement(['happy', 'sad', 'excited', 'neutral', 'love']),
            'tags' => json_encode($this->faker->words(3)),
            'is_private' => $this->faker->boolean(30),
        ];
    }
}