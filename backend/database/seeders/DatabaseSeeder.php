<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Contract;
use App\Models\Service;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(SettingsSeeder::class);

        // Create admin user
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'tulioadmin@gmail.com',
            'password' => bcrypt('1234'),
            'role' => 'admin',
        ]);

        // Create sample customers
        $user1 = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $user2 = User::factory()->create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        // Create contracts for user1
        $contract1 = Contract::create([
            'user_id' => $user1->id,
            'contract_number' => 'CT001',
            'start_date' => '2025-01-01',
            'status' => 'active',
        ]);

        $contract2 = Contract::create([
            'user_id' => $user1->id,
            'contract_number' => 'CT002',
            'start_date' => '2025-02-01',
            'status' => 'active',
        ]);

        // Create contracts for user2
        $contract3 = Contract::create([
            'user_id' => $user2->id,
            'contract_number' => 'CT003',
            'start_date' => '2025-03-01',
            'status' => 'active',
        ]);

        // Create services with new fields
        Service::create([
            'contract_id' => $contract1->id,
            'type' => 'internet',
            'plan_name' => 'Internet Básico',
            'price' => 29.99,
            'mbps' => 50,
            'phone_line' => false,
        ]);

        Service::create([
            'contract_id' => $contract1->id,
            'type' => 'tv',
            'plan_name' => 'TV Básica',
            'price' => 19.99,
            'mbps' => null,
            'phone_line' => false,
        ]);

        Service::create([
            'contract_id' => $contract2->id,
            'type' => 'internet',
            'plan_name' => 'Internet Premium',
            'price' => 49.99,
            'mbps' => 100,
            'phone_line' => true,
        ]);

        Service::create([
            'contract_id' => $contract3->id,
            'type' => 'tv',
            'plan_name' => 'TV Premium',
            'price' => 39.99,
            'mbps' => null,
            'phone_line' => false,
        ]);
    }
}
