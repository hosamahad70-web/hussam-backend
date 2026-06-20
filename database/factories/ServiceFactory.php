<?php

namespace Database\Factories;

use App\Models\Service;
use App\Models\Category;
use App\Models\District;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        return [
            'id' => (string) Str::uuid(),
            'name_ar' => 'Test Service',
            'price' => 100,
            'provider_id' => \App\Models\User::factory(),
            'category_id' => Category::factory(),
            'district_id' => District::factory(),
        ];
    }
}
