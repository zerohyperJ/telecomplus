<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // User roles
            ['key' => 'user_roles', 'value' => 'admin', 'description' => 'Administrator role'],
            ['key' => 'user_roles', 'value' => 'customer', 'description' => 'Customer role'],

            // Contract statuses
            ['key' => 'contract_statuses', 'value' => 'active', 'description' => 'Active contract'],
            ['key' => 'contract_statuses', 'value' => 'suspended', 'description' => 'Suspended contract'],
            ['key' => 'contract_statuses', 'value' => 'cancelled', 'description' => 'Cancelled contract'],

            // Service types
            ['key' => 'service_types', 'value' => 'internet', 'description' => 'Internet service'],
            ['key' => 'service_types', 'value' => 'tv', 'description' => 'Television service'],
            ['key' => 'service_types', 'value' => 'phone', 'description' => 'Telephone service'],

            // Internet plans
            ['key' => 'internet_plans', 'value' => 'basic_50', 'description' => 'Basic Internet 50 Mbps'],
            ['key' => 'internet_plans', 'value' => 'premium_100', 'description' => 'Premium Internet 100 Mbps'],
            ['key' => 'internet_plans', 'value' => 'ultra_200', 'description' => 'Ultra Internet 200 Mbps'],

            // TV plans
            ['key' => 'tv_plans', 'value' => 'basic', 'description' => 'Basic TV package'],
            ['key' => 'tv_plans', 'value' => 'premium', 'description' => 'Premium TV package'],
            ['key' => 'tv_plans', 'value' => 'sports', 'description' => 'Sports TV package'],

            // Phone plans
            ['key' => 'phone_plans', 'value' => 'local', 'description' => 'Local calls only'],
            ['key' => 'phone_plans', 'value' => 'national', 'description' => 'National calls'],
            ['key' => 'phone_plans', 'value' => 'international', 'description' => 'International calls'],

            // Payment methods
            ['key' => 'payment_methods', 'value' => 'credit_card', 'description' => 'Credit card payment'],
            ['key' => 'payment_methods', 'value' => 'debit_card', 'description' => 'Debit card payment'],
            ['key' => 'payment_methods', 'value' => 'bank_transfer', 'description' => 'Bank transfer payment'],
            ['key' => 'payment_methods', 'value' => 'cash', 'description' => 'Cash payment'],

            // Billing cycles
            ['key' => 'billing_cycles', 'value' => 'monthly', 'description' => 'Monthly billing'],
            ['key' => 'billing_cycles', 'value' => 'quarterly', 'description' => 'Quarterly billing'],
            ['key' => 'billing_cycles', 'value' => 'yearly', 'description' => 'Yearly billing'],

            // Support ticket statuses
            ['key' => 'ticket_statuses', 'value' => 'open', 'description' => 'Open support ticket'],
            ['key' => 'ticket_statuses', 'value' => 'in_progress', 'description' => 'Ticket in progress'],
            ['key' => 'ticket_statuses', 'value' => 'resolved', 'description' => 'Resolved ticket'],
            ['key' => 'ticket_statuses', 'value' => 'closed', 'description' => 'Closed ticket'],

            // Support ticket priorities
            ['key' => 'ticket_priorities', 'value' => 'low', 'description' => 'Low priority ticket'],
            ['key' => 'ticket_priorities', 'value' => 'medium', 'description' => 'Medium priority ticket'],
            ['key' => 'ticket_priorities', 'value' => 'high', 'description' => 'High priority ticket'],
            ['key' => 'ticket_priorities', 'value' => 'urgent', 'description' => 'Urgent priority ticket'],
        ];

        DB::table('settings')->insert($settings);
    }
}