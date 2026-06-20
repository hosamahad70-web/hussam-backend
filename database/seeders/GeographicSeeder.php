<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Country;
use App\Models\Governorate;
use App\Models\District;

class GeographicSeeder extends Seeder
{
    public function run(): void
    {
        $country = Country::create([
            'name_ar' => 'اليمن',
            'code' => 'YE',
        ]);

        $gov = Governorate::create([
            'name_ar' => 'تعز',
            'slug' => Str::slug('تعز'),
            'country_id' => $country->id,
        ]);

        District::create([
            'name_ar' => 'صالة',
            'slug' => Str::slug('صالة'),
            'governorate_id' => $gov->id,
        ]);

        District::create([
            'name_ar' => 'المظفر',
            'slug' => Str::slug('المظفر'),
            'governorate_id' => $gov->id,
        ]);
    }
}
