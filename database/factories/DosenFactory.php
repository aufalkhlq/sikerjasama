<?php

namespace Database\Factories;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Jetstream\Features;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class DosenFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name'              => $this->faker->name(),
            'email'             => $this->faker->unique()->safeEmail(),
            'institution'       => $this->faker->company(),
            'email_verified_at' => now(),
            'password'          => bcrypt('password'), // default password
            'remember_token'    => Str::random(10),

            'profile_photo_path' => null,

            // Tambahan kolom lain
            'prefix_title'      => $this->faker->title(),
            'suffix_title'      => $this->faker->randomElement(['M.Pd', 'S.Pd', 'PhD', 'M.Kom', 'M.T']),
            'employee_id_number'=> $this->faker->numerify('EMP###'),
            'department'        => $this->faker->randomElement(['Teknik Informatika', 'Sistem Informasi', 'Ilmu Komputer']),
            'type'              => 'dosen',
            'rank'              => $this->faker->randomElement(['III A', 'III B', 'III C', 'IV A']),
            'functional_position' => $this->faker->randomElement(['Lektor', 'Asisten Ahli', 'Lektor Kepala']),
            'employment_status' => $this->faker->randomElement(['Aktif', 'Cuti', 'Nonaktif']),

            'system_role'       => 'dosen',

            'no_wa'             => $this->faker->numerify('628##########'),

            'created_at'        => now(),
            'updated_at'        => now(),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indicate that the user should have a personal team.
     */
    public function withPersonalTeam(?callable $callback = null): static
    {
        if (! Features::hasTeamFeatures()) {
            return $this->state([]);
        }

        return $this->has(
            Team::factory()
                ->state(fn (array $attributes, User $user) => [
                    'name' => $user->name.'\'s Team',
                    'user_id' => $user->id,
                    'personal_team' => true,
                ])
                ->when(is_callable($callback), $callback),
            'ownedTeams'
        );
    }
}
