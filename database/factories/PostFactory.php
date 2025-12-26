<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Post;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    protected $model = Post::class;
    
    public function definition()
    {
        return [
            'titulo' => $this->faker->sentence(), // Genera un título aleatorio
            'contenido' => $this->faker->paragraphs(3, true), // Genera contenido, 3 párrafos
        ];
    }
}
