<?php

namespace Database\Factories;

use App\Models\Kalkulator;
use App\Models\KategoriKalkulator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Kalkulator>
 */
class KalkulatorFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Kalkulator::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nama = fake()->words(3, true);

        return [
            'kategori_id' => KategoriKalkulator::factory(),
            'nama' => ucfirst($nama),
            'slug' => fake()->unique()->slug(),
            'deskripsi_singkat' => fake()->sentence(15),
            'deskripsi' => fake()->paragraphs(3, true),
            'schema_input' => [
                'fields' => [
                    [
                        'name' => 'input1',
                        'type' => 'number',
                        'label' => 'Input 1',
                        'rules' => 'required|numeric',
                    ],
                ],
            ],
            'meta_title' => fake()->text(50), // Max 60 chars in DB
            'meta_description' => fake()->text(150), // Max 160 chars in DB
            'unggulan' => fake()->boolean(30), // 30% chance of being featured
            'aktif' => fake()->boolean(80), // 80% chance of being active
            'urutan' => fake()->numberBetween(0, 100),
        ];
    }

    /**
     * Indicate that the calculator is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'aktif' => true,
        ]);
    }

    /**
     * Indicate that the calculator is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'aktif' => false,
        ]);
    }

    /**
     * Indicate that the calculator is featured.
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'unggulan' => true,
        ]);
    }

    /**
     * Indicate that the calculator is not featured.
     */
    public function notFeatured(): static
    {
        return $this->state(fn (array $attributes) => [
            'unggulan' => false,
        ]);
    }
}
