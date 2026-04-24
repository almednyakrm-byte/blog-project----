<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // 1. إنشاء مستخدم إذا لم يكن موجوداً
        $user = User::firstOrCreate(
            ['email' => 'akram@test.com'],  // شرط البحث
            [                               // البيانات إذا لم يوجد
                'name' => 'Akram',
                'password' => bcrypt('password123'),
            ]
        );

        // 2. إنشاء مقال واحد
        $post = Post::create([
            'title' => 'أول مقال لي من Seeder',
            'body' => 'هذا المحتوى تم إنشاؤه تلقائياً بواسطة Seeder',
            'user_id' => $user->id,

        ]);
        // 3. إنشاء مقالات إضافية باستخدام Factory (اختياري)
        // Post::factory(5)->create(['user_id' => $user->id]);

        // 4. عرض رسالة في التيرمينال
        $this->command->info('تم إنشاء مستخدم ومقال بنجاح!');
        $this->command->info('البريد: akram@test.com | كلمة المرور: password123');
    }
}
