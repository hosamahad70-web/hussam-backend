<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. استدعاء سيدر المواقع الجغرافية (تعز ثم اليمن) الذي حفظته لتوك
        $this->call(LocationSeeder::class);

        // 2. إنشاء أقسام تجريبية بالمنصة (Category)
        $category = Category::create([
            'name_ar' => 'خدمات برمجية وتقنية',
            'slug' => 'tech-and-programming',
        ]);

        Category::create([
            'name_ar' => 'تصميم وجرافيكس',
            'slug' => 'design-and-graphics',
        ]);

        // 3. إنشاء مستخدم تجريبي بصلاحية (مقدم خدمة / Provider)
        $provider = User::create([
            'name' => 'حسام المزود',
            'email' => 'provider@hussam.com',
            'password' => Hash::make('password123'),
            'role' => 'provider', 
        ]);

        // إنشاء الملف الشخصي التابع لمزود الخدمة
        $provider->providerProfile()->create([
            // يمكنك تركها فارغة حالياً أو إضافة أي حقول إضافية يتطلبها الـ Profile
        ]);

        // 4. إنشاء مستخدم تجريبي بصلاحية (عميل / Customer)
        User::create([
            'name' => 'أحمد العميل',
            'email' => 'customer@hussam.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);
    }
}
