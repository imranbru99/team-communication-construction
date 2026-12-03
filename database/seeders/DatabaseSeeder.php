<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TeamCommunicationConstructionRecord;
use App\Models\TeamCommunicationConstructionParty;
use App\Models\TeamCommunicationConstructionCash;
use App\Models\TeamCommunicationConstructionCrew;
use App\Models\TeamCommunicationConstructionSupply;
use App\Models\TeamCommunicationConstructionDiary;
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
                'name' => 'Amberyard Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+2700000263',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@team-communication-construction.test'],
            [
                'name' => 'Amara Diallo Amberyard',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+27000002631',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@team-communication-construction.test'],
            [
                'name' => 'Chika Bello Amberyard',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+27000002632',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Amberyard',
            'legal_name' => 'Amberyard Team Communication Construction',
            'tagline' => 'Team Communication Construction in Johannesburg',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'South Africa',
            'city' => 'Johannesburg',
            'currency' => 'ZAR',
            'address' => '363 Rivonia Road, Johannesburg, South Africa',
            'timezone' => 'Africa/Johannesburg',
            'locale' => 'en_ZA',
            'company_phone' => '+2700000263',
            'company_email' => 'hello@team-communication-construction.test',
            'whatsapp' => '2700000263',
            'service_area' => 'Johannesburg, South Africa',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'AMBE-0263',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TeamCommunicationConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Team Communication Construction record 1 · Amara Diallo Amberyard · Amberyard'],
            [
                'job_code' => 'Team Communication Construction record 1 · Amara Diallo Amberyard · Amberyard',
                'site_name' => 'Amara Diallo Amberyard',
                'cost_to_date' => 237.00,
                'report_on' => '2026-12-21',
                'channel_name' => 'Amara Diallo Amberyard',
                'window_start' => '2026-12-21 08:15:00'
            ]
        );
        TeamCommunicationConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Team Communication Construction record 2 · Chika Bello Amberyard · Amberyard'],
            [
                'job_code' => 'Team Communication Construction record 2 · Chika Bello Amberyard · Amberyard',
                'site_name' => 'Chika Bello Amberyard',
                'cost_to_date' => 261.00,
                'report_on' => '2026-12-22',
                'channel_name' => 'Chika Bello Amberyard',
                'window_start' => '2026-12-22 09:15:00'
            ]
        );
        TeamCommunicationConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Team Communication Construction record 3 · Kwame Diallo Amberyard · Amberyard'],
            [
                'job_code' => 'Team Communication Construction record 3 · Kwame Diallo Amberyard · Amberyard',
                'site_name' => 'Kwame Diallo Amberyard',
                'cost_to_date' => 285.00,
                'report_on' => '2026-12-23',
                'channel_name' => 'Kwame Diallo Amberyard',
                'window_start' => '2026-12-23 10:15:00'
            ]
        );
        TeamCommunicationConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Team Communication Construction record 4 · Amina Bello Amberyard · Amberyard'],
            [
                'job_code' => 'Team Communication Construction record 4 · Amina Bello Amberyard · Amberyard',
                'site_name' => 'Amina Bello Amberyard',
                'cost_to_date' => 309.00,
                'report_on' => '2026-12-24',
                'channel_name' => 'Amina Bello Amberyard',
                'window_start' => '2026-12-24 11:15:00'
            ]
        );
        TeamCommunicationConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Team Communication Construction party 1 · Jelani Diallo Amberyard · Amberyard'],
            [
                'account_name' => 'Team Communication Construction party 1 · Jelani Diallo Amberyard · Amberyard',
                'contact_name' => 'Jelani Diallo Amberyard',
                'open_balance' => 248.00,
                'credit_ok' => true,
                'reference_code' => 'Johannesburg Reference 1',
                'window_end' => '2026-12-21 08:15:00'
            ]
        );
        TeamCommunicationConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Team Communication Construction party 2 · Zuri Bello Amberyard · Amberyard'],
            [
                'account_name' => 'Team Communication Construction party 2 · Zuri Bello Amberyard · Amberyard',
                'contact_name' => 'Zuri Bello Amberyard',
                'open_balance' => 272.00,
                'credit_ok' => false,
                'reference_code' => 'Johannesburg Reference 2',
                'window_end' => '2026-12-22 09:15:00'
            ]
        );
        TeamCommunicationConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Team Communication Construction party 3 · Kofi Diallo Amberyard · Amberyard'],
            [
                'account_name' => 'Team Communication Construction party 3 · Kofi Diallo Amberyard · Amberyard',
                'contact_name' => 'Kofi Diallo Amberyard',
                'open_balance' => 296.00,
                'credit_ok' => true,
                'reference_code' => 'Johannesburg Reference 3',
                'window_end' => '2026-12-23 10:15:00'
            ]
        );
        TeamCommunicationConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Team Communication Construction party 4 · Ayo Bello Amberyard · Amberyard'],
            [
                'account_name' => 'Team Communication Construction party 4 · Ayo Bello Amberyard · Amberyard',
                'contact_name' => 'Ayo Bello Amberyard',
                'open_balance' => 320.00,
                'credit_ok' => false,
                'reference_code' => 'Johannesburg Reference 4',
                'window_end' => '2026-12-24 11:15:00'
            ]
        );
        TeamCommunicationConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Team Communication Construction cash 1 · Imani Diallo Amberyard · Amberyard'],
            [
                'payer_name' => 'Team Communication Construction cash 1 · Imani Diallo Amberyard · Amberyard',
                'tax_amount' => 259.00,
                'money_state' => 'draft',
                'currency_code' => 'Johannesburg Currency 1',
                'approved_flag' => true,
                'money_note' => 'Team Communication Construction cash 1 · Imani Diallo Amberyard · Amberyard is a construction row for Amberyard in Johannesburg, South Africa. The amount on this row is 259.00 ZAR. It belongs on the Money · Amberyard book and is not reused by another application.'
            ]
        );
        TeamCommunicationConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Team Communication Construction cash 2 · Thabo Bello Amberyard · Amberyard'],
            [
                'payer_name' => 'Team Communication Construction cash 2 · Thabo Bello Amberyard · Amberyard',
                'tax_amount' => 283.00,
                'money_state' => 'sent',
                'currency_code' => 'Johannesburg Currency 2',
                'approved_flag' => false,
                'money_note' => 'Team Communication Construction cash 2 · Thabo Bello Amberyard · Amberyard is a construction row for Amberyard in Johannesburg, South Africa. The amount on this row is 283.00 ZAR. It belongs on the Money · Amberyard book and is not reused by another application.'
            ]
        );
        TeamCommunicationConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Team Communication Construction cash 3 · Nia Diallo Amberyard · Amberyard'],
            [
                'payer_name' => 'Team Communication Construction cash 3 · Nia Diallo Amberyard · Amberyard',
                'tax_amount' => 307.00,
                'money_state' => 'partial',
                'currency_code' => 'Johannesburg Currency 3',
                'approved_flag' => true,
                'money_note' => 'Team Communication Construction cash 3 · Nia Diallo Amberyard · Amberyard is a construction row for Amberyard in Johannesburg, South Africa. The amount on this row is 307.00 ZAR. It belongs on the Money · Amberyard book and is not reused by another application.'
            ]
        );
        TeamCommunicationConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Team Communication Construction cash 4 · Sefu Bello Amberyard · Amberyard'],
            [
                'payer_name' => 'Team Communication Construction cash 4 · Sefu Bello Amberyard · Amberyard',
                'tax_amount' => 331.00,
                'money_state' => 'paid',
                'currency_code' => 'Johannesburg Currency 4',
                'approved_flag' => false,
                'money_note' => 'Team Communication Construction cash 4 · Sefu Bello Amberyard · Amberyard is a construction row for Amberyard in Johannesburg, South Africa. The amount on this row is 331.00 ZAR. It belongs on the Money · Amberyard book and is not reused by another application.'
            ]
        );
        TeamCommunicationConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Team Communication Construction crew 1 · Amara Diallo Amberyard · Amberyard'],
            [
                'role_title' => 'Team Communication Construction crew 1 · Amara Diallo Amberyard · Amberyard',
                'hours_week' => 85,
                'skill_name' => 'Amara Diallo Amberyard',
                'review_on' => '2026-12-21',
                'overtime_ok' => true,
                'language_name' => 'Amara Diallo Amberyard'
            ]
        );
        TeamCommunicationConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Team Communication Construction crew 2 · Chika Bello Amberyard · Amberyard'],
            [
                'role_title' => 'Team Communication Construction crew 2 · Chika Bello Amberyard · Amberyard',
                'hours_week' => 90,
                'skill_name' => 'Chika Bello Amberyard',
                'review_on' => '2026-12-22',
                'overtime_ok' => false,
                'language_name' => 'Chika Bello Amberyard'
            ]
        );
        TeamCommunicationConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Team Communication Construction crew 3 · Kwame Diallo Amberyard · Amberyard'],
            [
                'role_title' => 'Team Communication Construction crew 3 · Kwame Diallo Amberyard · Amberyard',
                'hours_week' => 5,
                'skill_name' => 'Kwame Diallo Amberyard',
                'review_on' => '2026-12-23',
                'overtime_ok' => true,
                'language_name' => 'Kwame Diallo Amberyard'
            ]
        );
        TeamCommunicationConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Team Communication Construction crew 4 · Amina Bello Amberyard · Amberyard'],
            [
                'role_title' => 'Team Communication Construction crew 4 · Amina Bello Amberyard · Amberyard',
                'hours_week' => 10,
                'skill_name' => 'Amina Bello Amberyard',
                'review_on' => '2026-12-24',
                'overtime_ok' => false,
                'language_name' => 'Amina Bello Amberyard'
            ]
        );
        TeamCommunicationConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Team Communication Construction supply 1 · Jelani Diallo Amberyard · Amberyard'],
            [
                'item_name' => 'Team Communication Construction supply 1 · Jelani Diallo Amberyard · Amberyard',
                'contact_name' => 'Jelani Diallo Amberyard',
                'contract_until' => '2026-12-21',
                'supply_note' => 'Team Communication Construction supply 1 · Jelani Diallo Amberyard · Amberyard is a construction row for Amberyard in Johannesburg, South Africa. The amount on this row is 281.00 ZAR. It belongs on the Suppliers · Team Communication Construction book and is not reused by another application.',
                'tax_number' => 'Johannesburg Tax number 1',
                'currency_code' => 'Johannesburg Currency 1'
            ]
        );
        TeamCommunicationConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Team Communication Construction supply 2 · Zuri Bello Amberyard · Amberyard'],
            [
                'item_name' => 'Team Communication Construction supply 2 · Zuri Bello Amberyard · Amberyard',
                'contact_name' => 'Zuri Bello Amberyard',
                'contract_until' => '2026-12-22',
                'supply_note' => 'Team Communication Construction supply 2 · Zuri Bello Amberyard · Amberyard is a construction row for Amberyard in Johannesburg, South Africa. The amount on this row is 305.00 ZAR. It belongs on the Suppliers · Team Communication Construction book and is not reused by another application.',
                'tax_number' => 'Johannesburg Tax number 2',
                'currency_code' => 'Johannesburg Currency 2'
            ]
        );
        TeamCommunicationConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Team Communication Construction supply 3 · Kofi Diallo Amberyard · Amberyard'],
            [
                'item_name' => 'Team Communication Construction supply 3 · Kofi Diallo Amberyard · Amberyard',
                'contact_name' => 'Kofi Diallo Amberyard',
                'contract_until' => '2026-12-23',
                'supply_note' => 'Team Communication Construction supply 3 · Kofi Diallo Amberyard · Amberyard is a construction row for Amberyard in Johannesburg, South Africa. The amount on this row is 329.00 ZAR. It belongs on the Suppliers · Team Communication Construction book and is not reused by another application.',
                'tax_number' => 'Johannesburg Tax number 3',
                'currency_code' => 'Johannesburg Currency 3'
            ]
        );
        TeamCommunicationConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Team Communication Construction supply 4 · Ayo Bello Amberyard · Amberyard'],
            [
                'item_name' => 'Team Communication Construction supply 4 · Ayo Bello Amberyard · Amberyard',
                'contact_name' => 'Ayo Bello Amberyard',
                'contract_until' => '2026-12-24',
                'supply_note' => 'Team Communication Construction supply 4 · Ayo Bello Amberyard · Amberyard is a construction row for Amberyard in Johannesburg, South Africa. The amount on this row is 353.00 ZAR. It belongs on the Suppliers · Team Communication Construction book and is not reused by another application.',
                'tax_number' => 'Johannesburg Tax number 4',
                'currency_code' => 'Johannesburg Currency 4'
            ]
        );
        TeamCommunicationConstructionDiary::query()->updateOrCreate(
            ['owner_name' => 'Team Communication Construction diary 1 · Imani Diallo Amberyard · Amberyard'],
            [
                'owner_name' => 'Team Communication Construction diary 1 · Imani Diallo Amberyard · Amberyard',
                'location_name' => 'Imani Diallo Amberyard',
                'entry_body' => 'Team Communication Construction diary 1 · Imani Diallo Amberyard · Amberyard is a construction row for Amberyard in Johannesburg, South Africa. The amount on this row is 292.00 ZAR. It belongs on the Diary · Amberyard book and is not reused by another application.',
                'cost_impact' => 292.00,
                'next_step' => 'Johannesburg Next step 1',
                'happened_at' => '2026-12-21 08:15:00'
            ]
        );
        TeamCommunicationConstructionDiary::query()->updateOrCreate(
            ['owner_name' => 'Team Communication Construction diary 2 · Thabo Bello Amberyard · Amberyard'],
            [
                'owner_name' => 'Team Communication Construction diary 2 · Thabo Bello Amberyard · Amberyard',
                'location_name' => 'Thabo Bello Amberyard',
                'entry_body' => 'Team Communication Construction diary 2 · Thabo Bello Amberyard · Amberyard is a construction row for Amberyard in Johannesburg, South Africa. The amount on this row is 316.00 ZAR. It belongs on the Diary · Amberyard book and is not reused by another application.',
                'cost_impact' => 316.00,
                'next_step' => 'Johannesburg Next step 2',
                'happened_at' => '2026-12-22 09:15:00'
            ]
        );
        TeamCommunicationConstructionDiary::query()->updateOrCreate(
            ['owner_name' => 'Team Communication Construction diary 3 · Nia Diallo Amberyard · Amberyard'],
            [
                'owner_name' => 'Team Communication Construction diary 3 · Nia Diallo Amberyard · Amberyard',
                'location_name' => 'Nia Diallo Amberyard',
                'entry_body' => 'Team Communication Construction diary 3 · Nia Diallo Amberyard · Amberyard is a construction row for Amberyard in Johannesburg, South Africa. The amount on this row is 340.00 ZAR. It belongs on the Diary · Amberyard book and is not reused by another application.',
                'cost_impact' => 340.00,
                'next_step' => 'Johannesburg Next step 3',
                'happened_at' => '2026-12-23 10:15:00'
            ]
        );
        TeamCommunicationConstructionDiary::query()->updateOrCreate(
            ['owner_name' => 'Team Communication Construction diary 4 · Sefu Bello Amberyard · Amberyard'],
            [
                'owner_name' => 'Team Communication Construction diary 4 · Sefu Bello Amberyard · Amberyard',
                'location_name' => 'Sefu Bello Amberyard',
                'entry_body' => 'Team Communication Construction diary 4 · Sefu Bello Amberyard · Amberyard is a construction row for Amberyard in Johannesburg, South Africa. The amount on this row is 364.00 ZAR. It belongs on the Diary · Amberyard book and is not reused by another application.',
                'cost_impact' => 364.00,
                'next_step' => 'Johannesburg Next step 4',
                'happened_at' => '2026-12-24 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'team-communication-construction-open'],
            [
                'title' => 'How Amberyard opens Team Communication Construction',
                'excerpt' => 'Amberyard\'s Team Communication Construction is the construction record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Amberyard in Johannesburg runs Team Communication Construction from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'team-communication-construction-monday'],
            [
                'title' => 'Team Communication Construction Monday checklist',
                'category' => 'construction',
                'body' => 'Open Team Communication Construction, then Money · Amberyard, then Diary · Amberyard. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
