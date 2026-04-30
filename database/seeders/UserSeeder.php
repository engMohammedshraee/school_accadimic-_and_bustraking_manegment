<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\School;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->delete();

        // إنشاء مستخدمين نموذجيين لكل مدرسة
        $schools = School::all();

        foreach ($schools as $school) {
            // مدير المدرسة
            User::create([
                'school_id' => $school->id,
                'name' => 'مدير ' . $school->name,
                'email' => 'admin.' . Str::slug($school->name) . '@example.com',
                'username' => 'admin_' . $school->id,
                'user_type' => 'staff',
                'phone' => '+9665000000' . $school->id,
                'password' => Hash::make('password'),
            ]);
        }
    }
}
