<?php

namespace Database\Factories;

use App\Models\District;
use App\Models\Governorate;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class DistrictFactory extends Factory
{
    protected $model = District::class;

    public function definition(): array
    {
        return [
            'id' => (string) Str::uuid(),
            'name_ar' => $this->faker->city(),
            'slug' => $this->faker->slug(),
            'governorate_id' => Governorate::factory(),
        ];
    }
}
