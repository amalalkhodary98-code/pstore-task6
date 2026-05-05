<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        // Obtenir une catégorie existante aléatoire
        // Ou créer une nouvelle catégorie si aucune n'existe
        $category = Category::inRandomOrder()->first();

        if (! $category) {
            // Créer quelques catégories de base
            $categories = [
                ['name' => 'Électronique', 'slug' => 'electronique'],
                ['name' => 'Informatique', 'slug' => 'informatique'],
                ['name' => 'Jeux vidéo', 'slug' => 'jeux-video'],
                ['name' => 'Audio', 'slug' => 'audio'],
                ['name' => 'Téléphonie', 'slug' => 'telephonie'],
            ];

            foreach ($categories as $cat) {
                Category::create([
                    'name' => $cat['name'],
                    'slug' => $cat['slug'],
                    'description' => $this->faker->sentence(),
                    'is_active' => true,
                ]);
            }

            $category = Category::inRandomOrder()->first();
        }

        return [
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->paragraph(3),
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'stock' => $this->faker->numberBetween(0, 100),
            'category_id' => $category->id,
            'is_active' => $this->faker->boolean(90), // 90% to be active
        ];
    }

    // States optionnels for specific scenario
    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock' => 0,
        ]);
    }

    public function expensive(): static
    {
        return $this->state(fn (array $attributes) => [
            'price' => $this->faker->randomFloat(2, 500, 5000),
        ]);
    }

    // Nouveaux états utiles
    public function lowStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock' => $this->faker->numberBetween(1, 5),
        ]);
    }

    public function highStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock' => $this->faker->numberBetween(200, 1000),
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
