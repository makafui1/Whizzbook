<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Home Cleaning',
                'description' => 'Professional residential cleaning services.',
                'price' => 250,
                'duration' => 120,
            ],
            [
                'name' => 'Computer Repair',
                'description' => 'Computer diagnostics and technical support.',
                'price' => 150,
                'duration' => 60,
            ],
            [
                'name' => 'Business Consultation',
                'description' => 'Professional business advisory services.',
                'price' => 350,
                'duration' => 60,
            ],
            [
                'name' => 'Car Detailing',
                'description' => 'Interior and exterior vehicle cleaning.',
                'price' => 200,
                'duration' => 90,
            ],
            [
                'name' => 'Photography Session',
                'description' => 'Professional photography for individuals and businesses.',
                'price' => 500,
                'duration' => 120,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['name' => $service['name']],
                array_merge($service, ['is_active' => true])
            );
        }
    }
}