<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Patient>
 *
 * Factory ini menghasilkan data sintetis rekam medis pasien terpusat (RME).
 */
class PatientFactory extends Factory
{
    /**
     * Counter statis untuk generate patient_code berurutan.
     */
    protected static int $counter = 1;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $sequence    = str_pad(self::$counter++, 4, '0', STR_PAD_LEFT);
        $patientCode = "RM-{$sequence}";

        $displayName = fake()->name();
        $maskedNik   = '3201' . fake()->numerify('############');

        return [
            'patient_code' => $patientCode,
            'display_name' => $displayName,
            'masked_nik'   => $maskedNik,
            'age'          => fake()->numberBetween(35, 75),
            'sex'          => fake()->randomElement([0, 1]),
            'cp'           => fake()->randomElement([0, 1, 2, 3]),
            'trestbps'     => fake()->numberBetween(100, 180),
            'chol'         => fake()->numberBetween(160, 320),
            'fbs'          => fake()->randomElement([0, 1]),
            'restecg'      => fake()->randomElement([0, 1, 2]),
            'thalach'      => fake()->numberBetween(90, 190),
            'exang'        => fake()->randomElement([0, 1]),
            'oldpeak'      => fake()->randomFloat(1, 0, 4),
            'slope'        => fake()->randomElement([0, 1, 2]),
            'ca'           => fake()->randomElement([0, 1, 2, 3]),
            'thal'         => fake()->randomElement([1, 2, 3]),
        ];
    }
}
