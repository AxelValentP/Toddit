<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(), // Akan membuat user baru jika tidak disediakan
            'description' => fake()->paragraphs(3, true),
            'edited' => fake()->boolean(20), // 20% kemungkinan true
            'status' => true,
            'likes_count' => 0, // Akan di-update oleh seeder nanti
        ];
    }
}
