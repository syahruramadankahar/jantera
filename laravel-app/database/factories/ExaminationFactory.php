<?php

namespace Database\Factories;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Examination>
 *
 * Nilai atribut klinis diambil dari rentang realistis dataset Cleveland
 * Heart Disease (data publik, de-identifikasi). Ini adalah data sintetis,
 * bukan data klinis nyata. Tidak ada implikasi diagnosis medis.
 */
class ExaminationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Tentukan kategori output model secara acak (simulasi)
        $modelClass    = fake()->randomElement([0, 1]);
        $queueCategory = $modelClass === 1 ? 'A' : 'B';

        return [
            'patient_id'        => Patient::factory(),
            'user_id'           => User::factory()->perawat(),

            // 13 atribut klinis (nilai dari rentang dataset Cleveland)
            'age'               => fake()->numberBetween(29, 77),
            'sex'               => fake()->randomElement([0, 1]),
            'cp'                => fake()->randomElement([0, 1, 2, 3]),
            'trestbps'          => fake()->numberBetween(94, 200),
            'chol'              => fake()->numberBetween(126, 564),
            'fbs'               => fake()->randomElement([0, 1]),
            'restecg'           => fake()->randomElement([0, 1, 2]),
            'thalach'           => fake()->numberBetween(71, 202),
            'exang'             => fake()->randomElement([0, 1]),
            'oldpeak'           => fake()->randomFloat(2, 0.0, 6.2),
            'slope'             => fake()->randomElement([0, 1, 2]),
            'ca'                => fake()->randomElement([0, 1, 2, 3]),
            'thal'              => fake()->randomElement([0, 1, 2, 3]),

            // Output model (simulasi)
            'model_class'       => $modelClass,
            'model_probability' => fake()->randomFloat(4, 0.1, 0.99),
            'queue_category'    => $queueCategory,

            // Status
            'processing_status' => 'completed',
            'processed_at'      => now()->subMinutes(fake()->numberBetween(1, 60)),
        ];
    }

    /**
     * State untuk pemeriksaan yang masih draft (belum diproses).
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'model_class'       => null,
            'model_probability' => null,
            'queue_category'    => null,
            'processing_status' => 'draft',
            'processed_at'      => null,
        ]);
    }

    /**
     * State untuk pemeriksaan yang gagal diproses.
     */
    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'model_class'       => null,
            'model_probability' => null,
            'queue_category'    => null,
            'processing_status' => 'failed',
            'processed_at'      => null,
        ]);
    }
}

