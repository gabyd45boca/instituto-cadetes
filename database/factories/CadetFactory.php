<?php

namespace Database\Factories;

use App\Models\Cadet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cadet>
 */
class CadetFactory extends Factory
{
    protected $model = Cadet::class;

    public function definition(): array
    {
        $bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        $maritalStatuses = ['Soltero', 'Casado', 'Divorciado', 'Separado', 'Viudo'];
        $activities = ['Constante', 'Regular', 'No realiza'];
        $statuses = ['Activo', 'Baja', 'Egresado'];

        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'photo_path' => null,
            'dni' => fake()->unique()->numerify('########'),
            'birth_date' => fake()->dateTimeBetween('-24 years', '-18 years')->format('Y-m-d'),
            'birth_place' => fake()->city(),
            'blood_type' => fake()->randomElement($bloodTypes),
            'marital_status' => fake()->randomElement($maritalStatuses),
            'current_course_year' => (string) fake()->numberBetween(1, 3),
            'status' => fake()->randomElement($statuses),
            'weight' => fake()->randomFloat(2, 55, 95),
            'height' => fake()->randomFloat(2, 1.50, 1.95),
            'physical_activity' => fake()->randomElement($activities),
            'phone_cellular' => fake()->numerify('385########'),
            'phone_landline' => null,
            'email' => fake()->unique()->safeEmail(),
            'illnesses_spec' => null,
            'allergies_spec' => fake()->optional()->word(),
            'brothers_count' => fake()->numberBetween(0, 5),
        ];
    }
}
