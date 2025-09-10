<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Image>
 */
class ImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        $postImages = [
            'https://i.pinimg.com/736x/68/fc/d2/68fcd2232839c8a153f7f0c2de3d6130.jpg',
            'https://i.pinimg.com/1200x/0a/61/59/0a61594ab510ba94d9db9513dbf4a0d6.jpg',
            'https://i.pinimg.com/736x/e4/ae/61/e4ae61a9804eeda0dda506c0b43a552a.jpg',
            'https://i.pinimg.com/736x/1b/74/35/1b743585d9ade3c40be2636aa0235390.jpg',
            'https://i.pinimg.com/736x/12/fb/e0/12fbe0553621a01a411bf4edfda322db.jpg',
            'https://i.pinimg.com/736x/81/9a/7e/819a7ec5dd2213e614f573b960340ba8.jpg',
        ];

        return [
            'post_id' => Post::factory(),
            'path' => fake()->randomElement($postImages), // Mengambil gambar acak dari array
        ];
    }
}
