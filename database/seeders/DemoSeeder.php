<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\OrganizerProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Tài khoản Admin
        User::updateOrCreate(
            ['email' => 'admin@demo.test'],
            [
                'name' => 'Quản trị viên',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_locked' => false,
            ]
        );

        // Tài khoản Organizer đã được duyệt
        $organizer = User::updateOrCreate(
            ['email' => 'organizer@demo.test'],
            [
                'name' => 'Ban tổ chức Demo',
                'password' => Hash::make('password'),
                'role' => 'organizer',
                'is_locked' => false,
            ]
        );

        OrganizerProfile::updateOrCreate(
            ['user_id' => $organizer->id],
            [
                'org_name' => 'Công ty Tổ chức Sự kiện Demo',
                'phone' => '0900000000',
                'status' => 'approved',
            ]
        );

        // Tài khoản Customer
        User::updateOrCreate(
            ['email' => 'customer@demo.test'],
            [
                'name' => 'Khách hàng Demo',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'is_locked' => false,
            ]
        );

        // Danh mục sự kiện
        foreach (['Hội thảo', 'Workshop', 'Âm nhạc', 'Thể thao'] as $name) {
            Category::updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($name)],
                ['name' => $name]
            );
        }
    }
}