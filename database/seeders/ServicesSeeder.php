<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServicesSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['name' => 'Basic Haircut', 'category' => 'Hair', 'duration_minutes' => 30, 'price' => 250, 'is_active' => 1],
            ['name' => "Women's Haircut", 'category' => 'Hair', 'duration_minutes' => 45, 'price' => 350, 'is_active' => 1],
            ['name' => "Men's Haircut", 'category' => 'Hair', 'duration_minutes' => 30, 'price' => 200, 'is_active' => 1],
            ['name' => 'Hair Coloring (Full)', 'category' => 'Hair', 'duration_minutes' => 90, 'price' => 1500, 'is_active' => 1],
            ['name' => 'Hair Rebonding', 'category' => 'Hair', 'duration_minutes' => 60, 'price' => 1200, 'is_active' => 1],
            ['name' => 'Kids Haircut', 'category' => 'Hair', 'duration_minutes' => 20, 'price' => 150, 'is_active' => 1],
            ['name' => 'Bridal Hair & Makeup', 'category' => 'Hair', 'duration_minutes' => 60, 'price' => 2000, 'is_active' => 1],

            ['name' => 'Manicure', 'category' => 'Nails', 'duration_minutes' => 30, 'price' => 300, 'is_active' => 1],
            ['name' => 'Pedicure', 'category' => 'Nails', 'duration_minutes' => 45, 'price' => 450, 'is_active' => 1],
            ['name' => 'Mani & Pedi Package', 'category' => 'Nails', 'duration_minutes' => 75, 'price' => 650, 'is_active' => 1],
            ['name' => 'Gel Polish Application', 'category' => 'Nails', 'duration_minutes' => 45, 'price' => 600, 'is_active' => 1],
            ['name' => 'Nail Art (Basic)', 'category' => 'Nails', 'duration_minutes' => 30, 'price' => 350, 'is_active' => 1],

            ['name' => 'Facial Cleaning', 'category' => 'Spa', 'duration_minutes' => 60, 'price' => 1000, 'is_active' => 1],
            ['name' => 'Facial with Mask', 'category' => 'Spa', 'duration_minutes' => 75, 'price' => 1500, 'is_active' => 1],
            ['name' => 'Foot Spa', 'category' => 'Spa', 'duration_minutes' => 45, 'price' => 700, 'is_active' => 1],
            ['name' => 'Full Body Massage', 'category' => 'Spa', 'duration_minutes' => 90, 'price' => 1800, 'is_active' => 1],
            ['name' => 'Back Massage', 'category' => 'Spa', 'duration_minutes' => 45, 'price' => 900, 'is_active' => 1],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(['name' => $service['name']], $service);
        }
    }
}
