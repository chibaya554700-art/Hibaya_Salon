<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Service;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@salon.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('password'),
            ]
        );

        $services = [
            ['name' => 'Manicure',         'price' => 150, 'duration' => '30 mins',   'description' => 'Classic nail cleaning and polish.'],
            ['name' => 'Pedicure',          'price' => 180, 'duration' => '45 mins',   'description' => 'Foot soak and nail polish.'],
            ['name' => 'Gel Polish',        'price' => 350, 'duration' => '1 hour',    'description' => 'Long-lasting gel color application.'],
            ['name' => 'Nail Extension',    'price' => 650, 'duration' => '1.5 hours', 'description' => 'Acrylic nail extensions with design.'],
            ['name' => 'Nail Art',          'price' => 250, 'duration' => '45 mins',   'description' => 'Custom nail art designs.'],
            ['name' => 'Mani + Pedi Combo', 'price' => 299, 'duration' => '1 hour',    'description' => 'Full manicure and pedicure package.'],
        ];

        foreach ($services as $s) {
            Service::firstOrCreate(['name' => $s['name']], $s);
        }
    }
}