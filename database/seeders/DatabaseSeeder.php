<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SubscriptionPlan;
use App\Models\OwnerProfile;
use App\Models\CleanerProfile;
use App\Models\Unit;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create subscription plans for owners
        $ownerPlanBasic = SubscriptionPlan::create([
            'name' => 'Basic',
            'monthly_price' => 29.99,
            'features' => ['create_units', 'create_requests', 'messaging', 'analytics'],
            'max_units' => 5,
            'max_active_tasks' => 20,
            'role' => 'owner',
        ]);

        $ownerPlanPro = SubscriptionPlan::create([
            'name' => 'Pro',
            'monthly_price' => 79.99,
            'features' => ['create_units', 'create_requests', 'messaging', 'analytics', 'api_access'],
            'max_units' => 50,
            'max_active_tasks' => 200,
            'role' => 'owner',
        ]);

        // Create subscription plans for cleaners
        $cleanerPlanBasic = SubscriptionPlan::create([
            'name' => 'Basic',
            'monthly_price' => 9.99,
            'features' => ['view_requests', 'messaging', 'earnings_tracking'],
            'max_active_tasks' => 50,
            'role' => 'cleaner',
        ]);

        $cleanerPlanPro = SubscriptionPlan::create([
            'name' => 'Pro',
            'monthly_price' => 19.99,
            'features' => ['view_requests', 'messaging', 'earnings_tracking', 'api_access', 'advanced_filters'],
            'max_active_tasks' => 200,
            'role' => 'cleaner',
        ]);

        // Create demo owner
        $owner = User::create([
            'email' => 'owner@cleansync.local',
            'password' => bcrypt('password'),
            'name' => 'John Owner',
            'phone' => '+1-555-0100',
            'role' => 'owner',
            'subscription_plan_id' => $ownerPlanBasic->id,
            'subscription_expires_at' => Carbon::now()->addMonths(1),
        ]);

        OwnerProfile::create([
            'user_id' => $owner->id,
            'company_name' => 'Downtown Properties LLC',
            'default_currency' => 'USD',
            'timezone' => 'America/New_York',
        ]);

        // Create demo units
        Unit::create([
            'owner_id' => $owner->id,
            'name' => 'Cozy Downtown Studio',
            'full_address' => '123 Main St, New York, NY 10001',
            'unit_code' => 'DT-001',
            'default_rate' => 75.00,
            'typical_duration_minutes' => 120,
            'notes' => 'Glass door entry, staircase up to apartment',
            'active_flag' => true,
        ]);

        Unit::create([
            'owner_id' => $owner->id,
            'name' => 'Uptown 2-Bedroom',
            'full_address' => '456 Park Ave, New York, NY 10022',
            'unit_code' => 'UP-002',
            'default_rate' => 120.00,
            'typical_duration_minutes' => 180,
            'notes' => 'Key safe behind planter',
            'active_flag' => true,
        ]);

        // Create demo cleaners
        $cleaner1 = User::create([
            'email' => 'cleaner1@cleansync.local',
            'password' => bcrypt('password'),
            'name' => 'Maria Rodriguez',
            'phone' => '+1-555-0101',
            'role' => 'cleaner',
            'subscription_plan_id' => $cleanerPlanBasic->id,
            'subscription_expires_at' => Carbon::now()->addMonths(1),
        ]);

        CleanerProfile::create([
            'user_id' => $cleaner1->id,
            'base_location_lat' => 40.7128,
            'base_location_lng' => -74.0060,
            'service_area_geo' => json_encode([
                'type' => 'Point',
                'coordinates' => [-74.0060, 40.7128],
                'radius_km' => 5,
            ]),
            'availability' => json_encode(['mon' => true, 'tue' => true, 'wed' => true, 'thu' => true, 'fri' => true]),
            'skills_tags' => json_encode(['turnover', 'deep_clean', 'linens']),
        ]);

        $cleaner2 = User::create([
            'email' => 'cleaner2@cleansync.local',
            'password' => bcrypt('password'),
            'name' => 'James Chen',
            'phone' => '+1-555-0102',
            'role' => 'cleaner',
            'subscription_plan_id' => $cleanerPlanPro->id,
            'subscription_expires_at' => Carbon::now()->addMonths(1),
        ]);

        CleanerProfile::create([
            'user_id' => $cleaner2->id,
            'base_location_lat' => 40.7580,
            'base_location_lng' => -73.9855,
            'service_area_geo' => json_encode([
                'type' => 'Point',
                'coordinates' => [-73.9855, 40.7580],
                'radius_km' => 3,
            ]),
            'availability' => json_encode(['mon' => false, 'tue' => true, 'wed' => true, 'thu' => true, 'fri' => true, 'sat' => true]),
            'skills_tags' => json_encode(['turnover', 'eco_friendly']),
        ]);

        // Create demo admin
        User::create([
            'email' => 'admin@cleansync.local',
            'password' => bcrypt('password'),
            'name' => 'System Admin',
            'phone' => '+1-555-0103',
            'role' => 'admin',
        ]);

        $this->command->info('Demo data seeded successfully!');
    }
}
