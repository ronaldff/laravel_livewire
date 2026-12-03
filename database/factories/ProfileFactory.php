<?php

namespace Database\Factories;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Profile>
 */
class ProfileFactory extends Factory
{
    protected $model = Profile::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $skills = ['Laravel', 'Livewire', 'Vue.js', 'Tailwind'];
        $selectedSkills = fake()->randomElements($skills, rand(1, 3));

        $countries = ['India','United States'];

        $states = [
            'United States' => ['New York','California','Texas'],
            'India' => ['Delhi','Karnataka','Maharashtra']
        ];

        $cities = [
            'New York' => ['Buffalo','Rochester'],
            'California' => ['Los Angeles','San Francisco','San Diego'],
            'Texas' => ['Houston','Dallas','Austin'],
            'Delhi' => ['New Delhi','Dwarka'],
            'Karnataka' => ['Bangalore','Mysore','Hubli'],
            'Maharashtra' => ['Nagpur','Mumbai','PUNE'],
        ];

        $country = fake()->randomElement($countries);
        $state = fake()->randomElement($states[$country]);
        $city = fake()->randomElement($cities[$state]);

        return [
            'username' => fake()->unique()->userName(),
            'bio' => fake()->sentence(10),
            'skills' => json_encode($selectedSkills),
            'avatar' => null,
            'role' =>  fake()->randomElement(['Admin', 'Admin', 'Editor']),
            'experience_level' =>  fake()->randomElement(['begineer', 'intermediate', 'expert']),
            'receive_notifications' => fake()->boolean(),
            'country' => $country,
            'state' => $state,
            'city' => $city,
        ];
    }
}
