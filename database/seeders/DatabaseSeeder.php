<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Setting;
use App\Models\Page;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // Categories
        $categories = [
            ['name' => 'Laser Cutting', 'slug' => 'laser-cutting', 'description' => 'Precision laser cutting services.'],
            ['name' => 'Plasma Cutting', 'slug' => 'plasma-cutting', 'description' => 'High-quality plasma cutting.'],
            ['name' => 'Fabrication', 'slug' => 'fabrication', 'description' => 'Industrial metal fabrication.'],
            ['name' => 'Raw Materials', 'slug' => 'raw-materials', 'description' => 'High-grade industrial metals.'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Settings
        $settings = [
            'site_name' => 'Royal Engimech',
            'email' => 'info@royalengimech.com',
            'phone' => '+91 98765 43210',
            'address' => 'GIDC Industrial Estate, Rajkot, Gujarat, India',
            'footer_about' => 'Leading provider of precision engineering and industrial fabrication services.',
        ];

        foreach ($settings as $key => $value) {
            Setting::create(['key' => $key, 'value' => $value]);
        }

        // Default Pages
        Page::create([
            'title' => 'About Us',
            'slug' => 'about-us',
            'content' => '<h1>About Royal Engimech</h1><p>We are a leading provider of high-precision industrial services including Laser Cutting, Plasma Cutting, and Custom Fabrication. With years of experience and state-of-the-art machinery, we deliver quality that matters.</p>',
        ]);
    }
}
