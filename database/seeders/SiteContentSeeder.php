<?php

namespace Database\Seeders;

use App\Models\SiteContent;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $contents = [
            'site_name' => 'WhizzBook',

            'hero_title' =>
                'Professional services, made simple.',

            'hero_description' =>
                'Discover trusted services and book appointments at your convenience.',

            'about_title' =>
                'Your everyday services in one place',

            'about_description' =>
                'WhizzBook connects customers with convenient professional services through a simple online booking experience.',

            'contact_email' =>
                'hello@whizzbook.example.test',

            'footer_text' =>
                'WhizzBook. All rights reserved.',
        ];

        foreach ($contents as $key => $value) {
            SiteContent::firstOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}