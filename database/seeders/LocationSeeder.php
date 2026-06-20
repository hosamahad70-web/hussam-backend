<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;
use App\Models\Governorate;
use App\Models\District;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        // إنشاء الدولة باستخدام 'code' لأن هذا هو اسم العمود في قاعدة البيانات
        $yemen = Country::create([
            'name_ar' => 'اليمن',
            'code' => 'YE', 
        ]);

        // إنشاء المحافظة
        $taiz = Governorate::create([
            'country_id' => $yemen->id,
            'name_ar' => 'تعز',
            'slug' => 'taiz',
        ]);

        // إنشاء المديريات
        $taizDistricts = [
            ['name_ar' => 'القاهرة', 'slug' => 'al-qahira'],
            ['name_ar' => 'المظفر', 'slug' => 'al-mudhaffar'],
            ['name_ar' => 'صالة', 'slug' => 'salah'],
            ['name_ar' => 'الشمايتين', 'slug' => 'al-shamayatayn'],
            ['name_ar' => 'التربة', 'slug' => 'al-turba'],
            ['name_ar' => 'صبر الموادم', 'slug' => 'sabir-al-mawadim'],
        ];

        foreach ($taizDistricts as $district) {
            District::create([
                'governorate_id' => $taiz->id,
                'name_ar' => $district['name_ar'],
                'slug' => $district['slug'],
            ]);
        }
    }
}
