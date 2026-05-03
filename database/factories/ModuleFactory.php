<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ModuleFactory extends Factory
{
    public function definition()
    {
        return [
            'module_name' => $this->faker->word(), // Random module name
            'module_description' => $this->faker->sentence(10), // Random description
            'created_at' => now(), // Current timestamp
            'updated_at' => now(), // Current timestamp
        ];
    }
}
