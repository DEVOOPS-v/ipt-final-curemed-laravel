<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Service;

class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition()
    {
        return [
            'name' => $this->faker->word . ' Service',
            'description' => $this->faker->sentence(6),
            'price' => $this->faker->randomFloat(2, 50, 500),
        ];
    }
}