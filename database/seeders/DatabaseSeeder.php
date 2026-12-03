<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WeeklyTransportReviewRecord;
use App\Models\WeeklyTransportReviewParty;
use App\Models\WeeklyTransportReviewCash;
use App\Models\WeeklyTransportReviewCrew;
use App\Models\WeeklyTransportReviewSupply;
use App\Models\WeeklyTransportReviewDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Swiftline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4900000475',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@weekly-transport-review.test'],
            [
                'name' => 'Elena Silva Swiftline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+49000004751',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@weekly-transport-review.test'],
            [
                'name' => 'Jonas Horvat Swiftline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+49000004752',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Swiftline',
            'legal_name' => 'Swiftline Weekly Transport Review',
            'tagline' => 'Weekly Transport Review in Berlin',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Germany',
            'city' => 'Berlin',
            'currency' => 'EUR',
            'address' => '575 Friedrichstrasse, Berlin, Germany',
            'timezone' => 'Europe/Berlin',
            'locale' => 'de_DE',
            'company_phone' => '+4900000475',
            'company_email' => 'hello@weekly-transport-review.test',
            'whatsapp' => '4900000475',
            'service_area' => 'Berlin, Germany',
            'tax_name' => 'MwSt',
            'tax_rate' => '19',
            'invoice_prefix' => 'SWIF-0475',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WeeklyTransportReviewRecord::query()->updateOrCreate(
            ['unit_code' => 'Weekly Transport Review record 1 · Elena Silva Swiftline · Swiftline'],
            [
                'unit_code' => 'Weekly Transport Review record 1 · Elena Silva Swiftline · Swiftline',
                'plate_no' => 'Berlin Plate 1',
                'delivered' => true,
                'owner_name' => 'Elena Silva Swiftline',
                'location_name' => 'Elena Silva Swiftline',
                'quantity_count' => 27
            ]
        );
        WeeklyTransportReviewRecord::query()->updateOrCreate(
            ['unit_code' => 'Weekly Transport Review record 2 · Jonas Horvat Swiftline · Swiftline'],
            [
                'unit_code' => 'Weekly Transport Review record 2 · Jonas Horvat Swiftline · Swiftline',
                'plate_no' => 'Berlin Plate 2',
                'delivered' => false,
                'owner_name' => 'Jonas Horvat Swiftline',
                'location_name' => 'Jonas Horvat Swiftline',
                'quantity_count' => 32
            ]
        );
        WeeklyTransportReviewRecord::query()->updateOrCreate(
            ['unit_code' => 'Weekly Transport Review record 3 · Ines Silva Swiftline · Swiftline'],
            [
                'unit_code' => 'Weekly Transport Review record 3 · Ines Silva Swiftline · Swiftline',
                'plate_no' => 'Berlin Plate 3',
                'delivered' => true,
                'owner_name' => 'Ines Silva Swiftline',
                'location_name' => 'Ines Silva Swiftline',
                'quantity_count' => 37
            ]
        );
        WeeklyTransportReviewRecord::query()->updateOrCreate(
            ['unit_code' => 'Weekly Transport Review record 4 · Hugo Horvat Swiftline · Swiftline'],
            [
                'unit_code' => 'Weekly Transport Review record 4 · Hugo Horvat Swiftline · Swiftline',
                'plate_no' => 'Berlin Plate 4',
                'delivered' => false,
                'owner_name' => 'Hugo Horvat Swiftline',
                'location_name' => 'Hugo Horvat Swiftline',
                'quantity_count' => 42
            ]
        );
        WeeklyTransportReviewParty::query()->updateOrCreate(
            ['account_name' => 'Weekly Transport Review party 1 · Greta Silva Swiftline · Swiftline'],
            [
                'account_name' => 'Weekly Transport Review party 1 · Greta Silva Swiftline · Swiftline',
                'contact_name' => 'Greta Silva Swiftline',
                'credit_ok' => true,
                'opened_on' => '2026-12-17',
                'channel_name' => 'Greta Silva Swiftline',
                'external_ref' => 'Berlin External reference 1'
            ]
        );
        WeeklyTransportReviewParty::query()->updateOrCreate(
            ['account_name' => 'Weekly Transport Review party 2 · Luca Horvat Swiftline · Swiftline'],
            [
                'account_name' => 'Weekly Transport Review party 2 · Luca Horvat Swiftline · Swiftline',
                'contact_name' => 'Luca Horvat Swiftline',
                'credit_ok' => false,
                'opened_on' => '2026-12-18',
                'channel_name' => 'Luca Horvat Swiftline',
                'external_ref' => 'Berlin External reference 2'
            ]
        );
        WeeklyTransportReviewParty::query()->updateOrCreate(
            ['account_name' => 'Weekly Transport Review party 3 · Freya Silva Swiftline · Swiftline'],
            [
                'account_name' => 'Weekly Transport Review party 3 · Freya Silva Swiftline · Swiftline',
                'contact_name' => 'Freya Silva Swiftline',
                'credit_ok' => true,
                'opened_on' => '2026-12-19',
                'channel_name' => 'Freya Silva Swiftline',
                'external_ref' => 'Berlin External reference 3'
            ]
        );
        WeeklyTransportReviewParty::query()->updateOrCreate(
            ['account_name' => 'Weekly Transport Review party 4 · Mateo Horvat Swiftline · Swiftline'],
            [
                'account_name' => 'Weekly Transport Review party 4 · Mateo Horvat Swiftline · Swiftline',
                'contact_name' => 'Mateo Horvat Swiftline',
                'credit_ok' => false,
                'opened_on' => '2026-12-20',
                'channel_name' => 'Mateo Horvat Swiftline',
                'external_ref' => 'Berlin External reference 4'
            ]
        );
        WeeklyTransportReviewCash::query()->updateOrCreate(
            ['money_title' => 'Weekly Transport Review cash 1 · Clara Silva Swiftline · Swiftline'],
            [
                'money_title' => 'Weekly Transport Review cash 1 · Clara Silva Swiftline · Swiftline',
                'payer_name' => 'Clara Silva Swiftline',
                'due_on' => '2026-12-17',
                'net_amount' => 4287.00,
                'method_name' => 'cash',
                'money_note' => 'Weekly Transport Review cash 1 · Clara Silva Swiftline · Swiftline is a transport row for Swiftline in Berlin, Germany. The amount on this row is 4287.00 EUR. It belongs on the Money · Swiftline book and is not reused by another application.'
            ]
        );
        WeeklyTransportReviewCash::query()->updateOrCreate(
            ['money_title' => 'Weekly Transport Review cash 2 · Soren Horvat Swiftline · Swiftline'],
            [
                'money_title' => 'Weekly Transport Review cash 2 · Soren Horvat Swiftline · Swiftline',
                'payer_name' => 'Soren Horvat Swiftline',
                'due_on' => '2026-12-18',
                'net_amount' => 4311.00,
                'method_name' => 'card',
                'money_note' => 'Weekly Transport Review cash 2 · Soren Horvat Swiftline · Swiftline is a transport row for Swiftline in Berlin, Germany. The amount on this row is 4311.00 EUR. It belongs on the Money · Swiftline book and is not reused by another application.'
            ]
        );
        WeeklyTransportReviewCash::query()->updateOrCreate(
            ['money_title' => 'Weekly Transport Review cash 3 · Petra Silva Swiftline · Swiftline'],
            [
                'money_title' => 'Weekly Transport Review cash 3 · Petra Silva Swiftline · Swiftline',
                'payer_name' => 'Petra Silva Swiftline',
                'due_on' => '2026-12-19',
                'net_amount' => 4335.00,
                'method_name' => 'transfer',
                'money_note' => 'Weekly Transport Review cash 3 · Petra Silva Swiftline · Swiftline is a transport row for Swiftline in Berlin, Germany. The amount on this row is 4335.00 EUR. It belongs on the Money · Swiftline book and is not reused by another application.'
            ]
        );
        WeeklyTransportReviewCash::query()->updateOrCreate(
            ['money_title' => 'Weekly Transport Review cash 4 · Nolan Horvat Swiftline · Swiftline'],
            [
                'money_title' => 'Weekly Transport Review cash 4 · Nolan Horvat Swiftline · Swiftline',
                'payer_name' => 'Nolan Horvat Swiftline',
                'due_on' => '2026-12-20',
                'net_amount' => 4359.00,
                'method_name' => 'credit',
                'money_note' => 'Weekly Transport Review cash 4 · Nolan Horvat Swiftline · Swiftline is a transport row for Swiftline in Berlin, Germany. The amount on this row is 4359.00 EUR. It belongs on the Money · Swiftline book and is not reused by another application.'
            ]
        );
        WeeklyTransportReviewCrew::query()->updateOrCreate(
            ['crew_name' => 'Weekly Transport Review crew 1 · Elena Silva Swiftline · Swiftline'],
            [
                'crew_name' => 'Weekly Transport Review crew 1 · Elena Silva Swiftline · Swiftline',
                'role_title' => 'Berlin Role title 1',
                'hourly_rate' => 4298.00,
                'active_crew' => true,
                'overtime_ok' => true,
                'language_name' => 'Elena Silva Swiftline'
            ]
        );
        WeeklyTransportReviewCrew::query()->updateOrCreate(
            ['crew_name' => 'Weekly Transport Review crew 2 · Jonas Horvat Swiftline · Swiftline'],
            [
                'crew_name' => 'Weekly Transport Review crew 2 · Jonas Horvat Swiftline · Swiftline',
                'role_title' => 'Berlin Role title 2',
                'hourly_rate' => 4322.00,
                'active_crew' => false,
                'overtime_ok' => false,
                'language_name' => 'Jonas Horvat Swiftline'
            ]
        );
        WeeklyTransportReviewCrew::query()->updateOrCreate(
            ['crew_name' => 'Weekly Transport Review crew 3 · Ines Silva Swiftline · Swiftline'],
            [
                'crew_name' => 'Weekly Transport Review crew 3 · Ines Silva Swiftline · Swiftline',
                'role_title' => 'Berlin Role title 3',
                'hourly_rate' => 4346.00,
                'active_crew' => true,
                'overtime_ok' => true,
                'language_name' => 'Ines Silva Swiftline'
            ]
        );
        WeeklyTransportReviewCrew::query()->updateOrCreate(
            ['crew_name' => 'Weekly Transport Review crew 4 · Hugo Horvat Swiftline · Swiftline'],
            [
                'crew_name' => 'Weekly Transport Review crew 4 · Hugo Horvat Swiftline · Swiftline',
                'role_title' => 'Berlin Role title 4',
                'hourly_rate' => 4370.00,
                'active_crew' => false,
                'overtime_ok' => false,
                'language_name' => 'Hugo Horvat Swiftline'
            ]
        );
        WeeklyTransportReviewSupply::query()->updateOrCreate(
            ['supplier_name' => 'Weekly Transport Review supply 1 · Greta Silva Swiftline · Swiftline'],
            [
                'supplier_name' => 'Weekly Transport Review supply 1 · Greta Silva Swiftline · Swiftline',
                'item_name' => 'Greta Silva Swiftline',
                'last_cost' => 4309.00,
                'next_delivery' => '2026-12-17',
                'contract_until' => '2026-12-17',
                'supply_note' => 'Weekly Transport Review supply 1 · Greta Silva Swiftline · Swiftline is a transport row for Swiftline in Berlin, Germany. The amount on this row is 4309.00 EUR. It belongs on the Suppliers · Weekly Transport Review book and is not reused by another application.'
            ]
        );
        WeeklyTransportReviewSupply::query()->updateOrCreate(
            ['supplier_name' => 'Weekly Transport Review supply 2 · Luca Horvat Swiftline · Swiftline'],
            [
                'supplier_name' => 'Weekly Transport Review supply 2 · Luca Horvat Swiftline · Swiftline',
                'item_name' => 'Luca Horvat Swiftline',
                'last_cost' => 4333.00,
                'next_delivery' => '2026-12-18',
                'contract_until' => '2026-12-18',
                'supply_note' => 'Weekly Transport Review supply 2 · Luca Horvat Swiftline · Swiftline is a transport row for Swiftline in Berlin, Germany. The amount on this row is 4333.00 EUR. It belongs on the Suppliers · Weekly Transport Review book and is not reused by another application.'
            ]
        );
        WeeklyTransportReviewSupply::query()->updateOrCreate(
            ['supplier_name' => 'Weekly Transport Review supply 3 · Freya Silva Swiftline · Swiftline'],
            [
                'supplier_name' => 'Weekly Transport Review supply 3 · Freya Silva Swiftline · Swiftline',
                'item_name' => 'Freya Silva Swiftline',
                'last_cost' => 4357.00,
                'next_delivery' => '2026-12-19',
                'contract_until' => '2026-12-19',
                'supply_note' => 'Weekly Transport Review supply 3 · Freya Silva Swiftline · Swiftline is a transport row for Swiftline in Berlin, Germany. The amount on this row is 4357.00 EUR. It belongs on the Suppliers · Weekly Transport Review book and is not reused by another application.'
            ]
        );
        WeeklyTransportReviewSupply::query()->updateOrCreate(
            ['supplier_name' => 'Weekly Transport Review supply 4 · Mateo Horvat Swiftline · Swiftline'],
            [
                'supplier_name' => 'Weekly Transport Review supply 4 · Mateo Horvat Swiftline · Swiftline',
                'item_name' => 'Mateo Horvat Swiftline',
                'last_cost' => 4381.00,
                'next_delivery' => '2026-12-20',
                'contract_until' => '2026-12-20',
                'supply_note' => 'Weekly Transport Review supply 4 · Mateo Horvat Swiftline · Swiftline is a transport row for Swiftline in Berlin, Germany. The amount on this row is 4381.00 EUR. It belongs on the Suppliers · Weekly Transport Review book and is not reused by another application.'
            ]
        );
        WeeklyTransportReviewDiary::query()->updateOrCreate(
            ['entry_title' => 'Weekly Transport Review diary 1 · Clara Silva Swiftline · Swiftline'],
            [
                'entry_title' => 'Weekly Transport Review diary 1 · Clara Silva Swiftline · Swiftline',
                'happened_on' => '2026-12-17',
                'follow_up_on' => '2026-12-17',
                'closed_flag' => true,
                'public_flag' => true,
                'diary_note' => 'Weekly Transport Review diary 1 · Clara Silva Swiftline · Swiftline is a transport row for Swiftline in Berlin, Germany. The amount on this row is 4320.00 EUR. It belongs on the Diary · Swiftline book and is not reused by another application.'
            ]
        );
        WeeklyTransportReviewDiary::query()->updateOrCreate(
            ['entry_title' => 'Weekly Transport Review diary 2 · Soren Horvat Swiftline · Swiftline'],
            [
                'entry_title' => 'Weekly Transport Review diary 2 · Soren Horvat Swiftline · Swiftline',
                'happened_on' => '2026-12-18',
                'follow_up_on' => '2026-12-18',
                'closed_flag' => false,
                'public_flag' => false,
                'diary_note' => 'Weekly Transport Review diary 2 · Soren Horvat Swiftline · Swiftline is a transport row for Swiftline in Berlin, Germany. The amount on this row is 4344.00 EUR. It belongs on the Diary · Swiftline book and is not reused by another application.'
            ]
        );
        WeeklyTransportReviewDiary::query()->updateOrCreate(
            ['entry_title' => 'Weekly Transport Review diary 3 · Petra Silva Swiftline · Swiftline'],
            [
                'entry_title' => 'Weekly Transport Review diary 3 · Petra Silva Swiftline · Swiftline',
                'happened_on' => '2026-12-19',
                'follow_up_on' => '2026-12-19',
                'closed_flag' => true,
                'public_flag' => true,
                'diary_note' => 'Weekly Transport Review diary 3 · Petra Silva Swiftline · Swiftline is a transport row for Swiftline in Berlin, Germany. The amount on this row is 4368.00 EUR. It belongs on the Diary · Swiftline book and is not reused by another application.'
            ]
        );
        WeeklyTransportReviewDiary::query()->updateOrCreate(
            ['entry_title' => 'Weekly Transport Review diary 4 · Nolan Horvat Swiftline · Swiftline'],
            [
                'entry_title' => 'Weekly Transport Review diary 4 · Nolan Horvat Swiftline · Swiftline',
                'happened_on' => '2026-12-20',
                'follow_up_on' => '2026-12-20',
                'closed_flag' => false,
                'public_flag' => false,
                'diary_note' => 'Weekly Transport Review diary 4 · Nolan Horvat Swiftline · Swiftline is a transport row for Swiftline in Berlin, Germany. The amount on this row is 4392.00 EUR. It belongs on the Diary · Swiftline book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'weekly-transport-review-open'],
            [
                'title' => 'How Swiftline opens Weekly Transport Review',
                'excerpt' => 'Swiftline keeps Weekly Transport Review on one screen so a transport team in Berlin can see jobs, stock, and cash together.',
                'body' => 'Swiftline in Berlin runs Weekly Transport Review from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'weekly-transport-review-monday'],
            [
                'title' => 'Weekly Transport Review Monday checklist',
                'category' => 'transport',
                'body' => 'Open Weekly Transport Review, then Money · Swiftline, then Diary · Swiftline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
