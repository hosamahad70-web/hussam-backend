<?php

namespace Database\Factories;

use App\Models\Governorate;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class GovernorateFactory extends Factory
{
    protected $model = Governorate::class;

    public function definition(): array
    {
        $name = $this->faker->city();

        return [
            'id' => (string) Str::uuid(),
            'name_ar' => $name,
        ];
    }
}
