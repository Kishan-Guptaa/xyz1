<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed default test user if not exists
        if (User::where('email', 'test@example.com')->count() == 0) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => bcrypt('password'),
            ]);
        }

        // Seed plans
        $plans = [
            [
                'name' => 'Quantum Health Shield',
                'category' => 'health',
                'premium' => 18999,
                'coverage' => 5000000,
                'claim_ratio' => 99.10,
                'benefits' => 'Nanotech medical healing, Telepathic health advisor, Instant auto-ICU cover, Multi-galaxy cashless hospital network, Full neural therapy support',
                'icon' => 'heart',
            ],
            [
                'name' => 'Ether Protect Plan',
                'category' => 'life',
                'premium' => 12999,
                'coverage' => 15000000,
                'claim_ratio' => 98.70,
                'benefits' => 'Cryopreservation coverage, Digital consciousness backup, Multi-generational family protection, Real-time inheritance smart contract, Cyber-will execution',
                'icon' => 'shield',
            ],
            [
                'name' => 'Hyperdrive Auto Cover',
                'category' => 'vehicle',
                'premium' => 15499,
                'coverage' => 3000000,
                'claim_ratio' => 97.40,
                'benefits' => 'Anti-gravity crash shield, Autopilot collision repair, 3D crash virtual simulation, Instant drone damage scanning, Temporal vehicle replacement',
                'icon' => 'car',
            ],
            [
                'name' => 'Nebula Astro Travel',
                'category' => 'travel',
                'premium' => 4999,
                'coverage' => 2000000,
                'claim_ratio' => 96.80,
                'benefits' => 'Deep space travel medical, Warp drive delay cover, Planetary emergency evacuation, Multi-world baggage portal tracker, Astro-shield protection',
                'icon' => 'plane',
            ],
            [
                'name' => 'Orbital Dome Protection',
                'category' => 'home',
                'premium' => 8499,
                'coverage' => 8000000,
                'claim_ratio' => 98.20,
                'benefits' => 'Meteorite shield, Cyber-hacking perimeter guard, Automated nano-drone fire suppression, Smart-grid collapse backup power, Anti-earthquake levitation',
                'icon' => 'home',
            ],
        ];

        foreach ($plans as $plan) {
            \App\Models\Plan::updateOrCreate(
                ['name' => $plan['name']],
                $plan
            );
        }
    }
}
