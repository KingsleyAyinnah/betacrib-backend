<?php

namespace Database\Seeders;

use App\Models\AdminSetting;
use App\Models\Property;
use App\Models\PropertyMedia;
use App\Models\PropertyReview;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Admin Roles & Permissions
        $superAdminRole = \App\Models\AdminRole::create([
            'name' => 'Super Admin',
            'slug' => 'super-admin',
            'description' => 'Full control over the platform.',
        ]);

        $kycOfficerRole = \App\Models\AdminRole::create([
            'name' => 'KYC Officer',
            'slug' => 'kyc-officer',
            'description' => 'Responsible for KYC verification and audits.',
        ]);

        $supportRole = \App\Models\AdminRole::create([
            'name' => 'Customer Support',
            'slug' => 'support-agent',
            'description' => 'Moderates properties, maintenance, and disputes.',
        ]);

        $permissionsList = [
            'manage-users' => 'Manage user listings and suspend accounts',
            'manage-kyc' => 'Verify or reject NIN/BVN KYC requests',
            'manage-properties' => 'Moderate property listings and scores',
            'manage-leases' => 'Track lease contracts and dates',
            'manage-escrows' => 'Manual release or reverse escrow payouts',
            'manage-disputes' => 'Arbitrate tenant-landlord disputes',
            'manage-maintenance' => 'Track repair tickets',
            'manage-settings' => 'Modify app API credentials',
            'manage-reports' => 'Compile and export transaction statements',
        ];

        foreach ($permissionsList as $slug => $desc) {
            $perm = \App\Models\AdminPermission::create([
                'name' => ucwords(str_replace('-', ' ', $slug)),
                'slug' => $slug,
                'description' => $desc,
            ]);

            // Assign all to super admin, and specific ones to KYC/Support
            $superAdminRole->permissions()->attach($perm->id);

            if (in_array($slug, ['manage-kyc', 'manage-users'])) {
                $kycOfficerRole->permissions()->attach($perm->id);
            }

            if (in_array($slug, ['manage-properties', 'manage-disputes', 'manage-maintenance'])) {
                $supportRole->permissions()->attach($perm->id);
            }
        }

        // Create Default Admin Operator in admins table
        \App\Models\Admin::create([
            'full_name' => 'Super Admin Operator',
            'email' => 'admin@betacrib.com',
            'password' => Hash::make('password123'),
            'role_id' => $superAdminRole->id,
            'status' => 'active',
            'two_factor_secret' => 'NBSWY3DPEB3W64TBNQ==', // Base32 of mock secret
            'two_factor_confirmed_at' => now(),
        ]);

        // 1. Create Users
        $admin = User::create([
            'full_name' => 'BetaCrib Admin',
            'email' => 'admin@betacrib.com',
            'phone' => '+2348000000001',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'active',
            'phone_verified_at' => now(),
        ]);
        Wallet::create(['user_id' => $admin->id, 'available_balance' => 0.00]);

        $landlord = User::create([
            'full_name' => 'Alhaji Musa Danjuma',
            'email' => 'landlord@betacrib.com',
            'phone' => '+2348000000002',
            'password' => Hash::make('password123'),
            'role' => 'landlord',
            'status' => 'active',
            'phone_verified_at' => now(),
        ]);
        Wallet::create(['user_id' => $landlord->id, 'available_balance' => 2500000.00]); // Pre-funded

        $agent = User::create([
            'full_name' => 'Chinedu Okeke',
            'email' => 'agent@betacrib.com',
            'phone' => '+2348000000003',
            'password' => Hash::make('password123'),
            'role' => 'agent',
            'status' => 'active',
            'phone_verified_at' => now(),
        ]);
        Wallet::create(['user_id' => $agent->id, 'available_balance' => 120000.00]);

        $tenant = User::create([
            'full_name' => 'Tunde Folawiyo',
            'email' => 'tenant@betacrib.com',
            'phone' => '+2348000000004',
            'password' => Hash::make('password123'),
            'role' => 'tenant',
            'status' => 'active',
            'phone_verified_at' => now(),
            'transaction_pin' => Hash::make('123456'),
        ]);
        Wallet::create(['user_id' => $tenant->id, 'available_balance' => 4500000.00]); // Pre-funded

        // 2. Create Admin Settings
        AdminSetting::create([
            'key' => 'google_maps_key',
            'value' => 'AIzaSyMockKeyHereForGoogleMaps_BetaCrib',
            'description' => 'Google Maps SDK JavaScript & Native API Key',
            'type' => 'password',
        ]);

        AdminSetting::create([
            'key' => 'termii_api_key',
            'value' => 'TLMockAPIKeyTermii_BetaCrib_123',
            'description' => 'Termii SMS/WhatsApp Verification API Key',
            'type' => 'password',
        ]);

        AdminSetting::create([
            'key' => 'termii_sender_id',
            'value' => 'BetaCrib',
            'description' => 'Termii SMS Sender Identification',
            'type' => 'text',
        ]);

        AdminSetting::create([
            'key' => 'paystack_secret_key',
            'value' => 'sk_test_MockPaystackKey_123',
            'description' => 'Paystack API Secret Key for credit deposits',
            'type' => 'password',
        ]);

        // 3. Create Properties
        $prop1 = Property::create([
            'landlord_id' => $landlord->id,
            'agent_id' => $agent->id,
            'title' => 'Ultra-Premium Luxury Penthouse',
            'description' => 'Experience premium living in the heart of Ikoyi. Automated utilities, high-speed fiber internet, and 24/7 maximum armed estate security.',
            'address' => '45 Kingsway Road, Ikoyi',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'geo_lat' => 6.4531,
            'geo_lng' => 3.4328,
            'rent_amount' => 3500000.00,
            'caution_deposit' => 500000.00,
            'agent_fee_percent' => 10.00,
            'property_type' => 'apartment',
            'status' => 'active',
            'verified_score' => 95,
        ]);

        PropertyMedia::create([
            'property_id' => $prop1->id,
            'type' => 'image',
            'file_path' => 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=800&q=80',
            'is_primary' => true,
        ]);

        PropertyReview::create([
            'property_id' => $prop1->id,
            'tenant_id' => $tenant->id,
            'rating_overall' => 5,
            'rating_light' => 5,
            'rating_water' => 5,
            'rating_security' => 5,
            'rating_maintenance' => 4,
            'comment' => 'Unbelievable security and constant power! Best place I have ever rented in Lagos.',
            'is_verified' => true,
        ]);

        $prop2 = Property::create([
            'landlord_id' => $landlord->id,
            'agent_id' => null,
            'title' => 'Minimalist 3 Bedroom Duplex',
            'description' => 'Modern 3-bed duplex with beautiful lawns, dynamic Bento layouts, and solar inverter backup.',
            'address' => 'Block C2, Estate Road, Lekki Phase 1',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'geo_lat' => 6.4381,
            'geo_lng' => 3.4839,
            'rent_amount' => 2000000.00,
            'caution_deposit' => 300000.00,
            'agent_fee_percent' => 0.00,
            'property_type' => 'house',
            'status' => 'active',
            'verified_score' => 88,
        ]);

        PropertyMedia::create([
            'property_id' => $prop2->id,
            'type' => 'image',
            'file_path' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=800&q=80',
            'is_primary' => true,
        ]);
    }
}
