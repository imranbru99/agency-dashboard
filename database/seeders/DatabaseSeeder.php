<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AgencyDashboardRecord;
use App\Models\AgencyDashboardParty;
use App\Models\AgencyDashboardCash;
use App\Models\AgencyDashboardCrew;
use App\Models\AgencyDashboardSupply;
use App\Models\AgencyDashboardDiary;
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
                'name' => 'Fieldfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35300000658',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@agency-dashboard.test'],
            [
                'name' => 'Elena Lind Fieldfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+353000006581',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@agency-dashboard.test'],
            [
                'name' => 'Jonas Keller Fieldfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+353000006582',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fieldfield',
            'legal_name' => 'Fieldfield Agency Dashboard',
            'tagline' => 'Agency Dashboard in Dublin',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ireland',
            'city' => 'Dublin',
            'currency' => 'EUR',
            'address' => '758 Grafton Street, Dublin, Ireland',
            'timezone' => 'Europe/Dublin',
            'locale' => 'en_IE',
            'company_phone' => '+35300000658',
            'company_email' => 'hello@agency-dashboard.test',
            'whatsapp' => '35300000658',
            'service_area' => 'Dublin, Ireland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'FIEL-0658',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AgencyDashboardRecord::query()->updateOrCreate(
            ['matter_code' => 'Agency Dashboard record 1 · Elena Lind Fieldfield · Fieldfield'],
            [
                'matter_code' => 'Agency Dashboard record 1 · Elena Lind Fieldfield · Fieldfield',
                'opened_on' => '2026-12-11',
                'hours_logged' => 2942.00,
                'billable' => true,
                'tax_amount' => 2942.00,
                'balance_due' => 2942.00
            ]
        );
        AgencyDashboardRecord::query()->updateOrCreate(
            ['matter_code' => 'Agency Dashboard record 2 · Jonas Keller Fieldfield · Fieldfield'],
            [
                'matter_code' => 'Agency Dashboard record 2 · Jonas Keller Fieldfield · Fieldfield',
                'opened_on' => '2026-12-12',
                'hours_logged' => 2966.00,
                'billable' => false,
                'tax_amount' => 2966.00,
                'balance_due' => 2966.00
            ]
        );
        AgencyDashboardRecord::query()->updateOrCreate(
            ['matter_code' => 'Agency Dashboard record 3 · Ines Lind Fieldfield · Fieldfield'],
            [
                'matter_code' => 'Agency Dashboard record 3 · Ines Lind Fieldfield · Fieldfield',
                'opened_on' => '2026-12-13',
                'hours_logged' => 2990.00,
                'billable' => true,
                'tax_amount' => 2990.00,
                'balance_due' => 2990.00
            ]
        );
        AgencyDashboardRecord::query()->updateOrCreate(
            ['matter_code' => 'Agency Dashboard record 4 · Hugo Keller Fieldfield · Fieldfield'],
            [
                'matter_code' => 'Agency Dashboard record 4 · Hugo Keller Fieldfield · Fieldfield',
                'opened_on' => '2026-12-14',
                'hours_logged' => 3014.00,
                'billable' => false,
                'tax_amount' => 3014.00,
                'balance_due' => 3014.00
            ]
        );
        AgencyDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Agency Dashboard party 1 · Greta Lind Fieldfield · Fieldfield'],
            [
                'account_name' => 'Agency Dashboard party 1 · Greta Lind Fieldfield · Fieldfield',
                'contact_name' => 'Greta Lind Fieldfield',
                'owner_name' => 'Greta Lind Fieldfield',
                'due_on' => '2026-12-11',
                'window_end' => '2026-12-11 08:15:00',
                'source_name' => 'Greta Lind Fieldfield'
            ]
        );
        AgencyDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Agency Dashboard party 2 · Luca Keller Fieldfield · Fieldfield'],
            [
                'account_name' => 'Agency Dashboard party 2 · Luca Keller Fieldfield · Fieldfield',
                'contact_name' => 'Luca Keller Fieldfield',
                'owner_name' => 'Luca Keller Fieldfield',
                'due_on' => '2026-12-12',
                'window_end' => '2026-12-12 09:15:00',
                'source_name' => 'Luca Keller Fieldfield'
            ]
        );
        AgencyDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Agency Dashboard party 3 · Freya Lind Fieldfield · Fieldfield'],
            [
                'account_name' => 'Agency Dashboard party 3 · Freya Lind Fieldfield · Fieldfield',
                'contact_name' => 'Freya Lind Fieldfield',
                'owner_name' => 'Freya Lind Fieldfield',
                'due_on' => '2026-12-13',
                'window_end' => '2026-12-13 10:15:00',
                'source_name' => 'Freya Lind Fieldfield'
            ]
        );
        AgencyDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Agency Dashboard party 4 · Mateo Keller Fieldfield · Fieldfield'],
            [
                'account_name' => 'Agency Dashboard party 4 · Mateo Keller Fieldfield · Fieldfield',
                'contact_name' => 'Mateo Keller Fieldfield',
                'owner_name' => 'Mateo Keller Fieldfield',
                'due_on' => '2026-12-14',
                'window_end' => '2026-12-14 11:15:00',
                'source_name' => 'Mateo Keller Fieldfield'
            ]
        );
        AgencyDashboardCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Dashboard cash 1 · Clara Lind Fieldfield · Fieldfield'],
            [
                'payer_name' => 'Agency Dashboard cash 1 · Clara Lind Fieldfield · Fieldfield',
                'issued_on' => '2026-12-11',
                'tax_amount' => 2964.00,
                'paid_amount' => 2964.00,
                'approved_flag' => true,
                'money_note' => 'Agency Dashboard cash 1 · Clara Lind Fieldfield · Fieldfield is a professional services row for Fieldfield in Dublin, Ireland. The amount on this row is 2964.00 EUR. It belongs on the Money · Fieldfield book and is not reused by another application.'
            ]
        );
        AgencyDashboardCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Dashboard cash 2 · Soren Keller Fieldfield · Fieldfield'],
            [
                'payer_name' => 'Agency Dashboard cash 2 · Soren Keller Fieldfield · Fieldfield',
                'issued_on' => '2026-12-12',
                'tax_amount' => 2988.00,
                'paid_amount' => 2988.00,
                'approved_flag' => false,
                'money_note' => 'Agency Dashboard cash 2 · Soren Keller Fieldfield · Fieldfield is a professional services row for Fieldfield in Dublin, Ireland. The amount on this row is 2988.00 EUR. It belongs on the Money · Fieldfield book and is not reused by another application.'
            ]
        );
        AgencyDashboardCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Dashboard cash 3 · Petra Lind Fieldfield · Fieldfield'],
            [
                'payer_name' => 'Agency Dashboard cash 3 · Petra Lind Fieldfield · Fieldfield',
                'issued_on' => '2026-12-13',
                'tax_amount' => 3012.00,
                'paid_amount' => 3012.00,
                'approved_flag' => true,
                'money_note' => 'Agency Dashboard cash 3 · Petra Lind Fieldfield · Fieldfield is a professional services row for Fieldfield in Dublin, Ireland. The amount on this row is 3012.00 EUR. It belongs on the Money · Fieldfield book and is not reused by another application.'
            ]
        );
        AgencyDashboardCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Dashboard cash 4 · Nolan Keller Fieldfield · Fieldfield'],
            [
                'payer_name' => 'Agency Dashboard cash 4 · Nolan Keller Fieldfield · Fieldfield',
                'issued_on' => '2026-12-14',
                'tax_amount' => 3036.00,
                'paid_amount' => 3036.00,
                'approved_flag' => false,
                'money_note' => 'Agency Dashboard cash 4 · Nolan Keller Fieldfield · Fieldfield is a professional services row for Fieldfield in Dublin, Ireland. The amount on this row is 3036.00 EUR. It belongs on the Money · Fieldfield book and is not reused by another application.'
            ]
        );
        AgencyDashboardCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Dashboard crew 1 · Elena Lind Fieldfield · Fieldfield'],
            [
                'role_title' => 'Agency Dashboard crew 1 · Elena Lind Fieldfield · Fieldfield',
                'shift_name' => 'open',
                'hours_week' => 30,
                'station_name' => 'Elena Lind Fieldfield',
                'crew_note' => 'Agency Dashboard crew 1 · Elena Lind Fieldfield · Fieldfield is a professional services row for Fieldfield in Dublin, Ireland. The amount on this row is 2975.00 EUR. It belongs on the Crew · Dublin book and is not reused by another application.',
                'emergency_name' => 'Elena Lind Fieldfield'
            ]
        );
        AgencyDashboardCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Dashboard crew 2 · Jonas Keller Fieldfield · Fieldfield'],
            [
                'role_title' => 'Agency Dashboard crew 2 · Jonas Keller Fieldfield · Fieldfield',
                'shift_name' => 'mid',
                'hours_week' => 35,
                'station_name' => 'Jonas Keller Fieldfield',
                'crew_note' => 'Agency Dashboard crew 2 · Jonas Keller Fieldfield · Fieldfield is a professional services row for Fieldfield in Dublin, Ireland. The amount on this row is 2999.00 EUR. It belongs on the Crew · Dublin book and is not reused by another application.',
                'emergency_name' => 'Jonas Keller Fieldfield'
            ]
        );
        AgencyDashboardCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Dashboard crew 3 · Ines Lind Fieldfield · Fieldfield'],
            [
                'role_title' => 'Agency Dashboard crew 3 · Ines Lind Fieldfield · Fieldfield',
                'shift_name' => 'close',
                'hours_week' => 40,
                'station_name' => 'Ines Lind Fieldfield',
                'crew_note' => 'Agency Dashboard crew 3 · Ines Lind Fieldfield · Fieldfield is a professional services row for Fieldfield in Dublin, Ireland. The amount on this row is 3023.00 EUR. It belongs on the Crew · Dublin book and is not reused by another application.',
                'emergency_name' => 'Ines Lind Fieldfield'
            ]
        );
        AgencyDashboardCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Dashboard crew 4 · Hugo Keller Fieldfield · Fieldfield'],
            [
                'role_title' => 'Agency Dashboard crew 4 · Hugo Keller Fieldfield · Fieldfield',
                'shift_name' => 'night',
                'hours_week' => 45,
                'station_name' => 'Hugo Keller Fieldfield',
                'crew_note' => 'Agency Dashboard crew 4 · Hugo Keller Fieldfield · Fieldfield is a professional services row for Fieldfield in Dublin, Ireland. The amount on this row is 3047.00 EUR. It belongs on the Crew · Dublin book and is not reused by another application.',
                'emergency_name' => 'Hugo Keller Fieldfield'
            ]
        );
        AgencyDashboardSupply::query()->updateOrCreate(
            ['item_name' => 'Agency Dashboard supply 1 · Greta Lind Fieldfield · Fieldfield'],
            [
                'item_name' => 'Agency Dashboard supply 1 · Greta Lind Fieldfield · Fieldfield',
                'sku_code' => 'Dublin Supplier SKU 1',
                'min_order' => 30,
                'contract_until' => '2026-12-11',
                'quality_ok' => true,
                'tax_number' => 'Dublin Tax number 1'
            ]
        );
        AgencyDashboardSupply::query()->updateOrCreate(
            ['item_name' => 'Agency Dashboard supply 2 · Luca Keller Fieldfield · Fieldfield'],
            [
                'item_name' => 'Agency Dashboard supply 2 · Luca Keller Fieldfield · Fieldfield',
                'sku_code' => 'Dublin Supplier SKU 2',
                'min_order' => 35,
                'contract_until' => '2026-12-12',
                'quality_ok' => false,
                'tax_number' => 'Dublin Tax number 2'
            ]
        );
        AgencyDashboardSupply::query()->updateOrCreate(
            ['item_name' => 'Agency Dashboard supply 3 · Freya Lind Fieldfield · Fieldfield'],
            [
                'item_name' => 'Agency Dashboard supply 3 · Freya Lind Fieldfield · Fieldfield',
                'sku_code' => 'Dublin Supplier SKU 3',
                'min_order' => 40,
                'contract_until' => '2026-12-13',
                'quality_ok' => true,
                'tax_number' => 'Dublin Tax number 3'
            ]
        );
        AgencyDashboardSupply::query()->updateOrCreate(
            ['item_name' => 'Agency Dashboard supply 4 · Mateo Keller Fieldfield · Fieldfield'],
            [
                'item_name' => 'Agency Dashboard supply 4 · Mateo Keller Fieldfield · Fieldfield',
                'sku_code' => 'Dublin Supplier SKU 4',
                'min_order' => 45,
                'contract_until' => '2026-12-14',
                'quality_ok' => false,
                'tax_number' => 'Dublin Tax number 4'
            ]
        );
        AgencyDashboardDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Dashboard diary 1 · Clara Lind Fieldfield · Fieldfield'],
            [
                'owner_name' => 'Agency Dashboard diary 1 · Clara Lind Fieldfield · Fieldfield',
                'location_name' => 'Clara Lind Fieldfield',
                'entry_body' => 'Agency Dashboard diary 1 · Clara Lind Fieldfield · Fieldfield is a professional services row for Fieldfield in Dublin, Ireland. The amount on this row is 2997.00 EUR. It belongs on the Diary · Fieldfield book and is not reused by another application.',
                'attachment_ref' => 'Dublin File reference 1',
                'diary_note' => 'Agency Dashboard diary 1 · Clara Lind Fieldfield · Fieldfield is a professional services row for Fieldfield in Dublin, Ireland. The amount on this row is 2997.00 EUR. It belongs on the Diary · Fieldfield book and is not reused by another application.',
                'happened_on' => '2026-12-11'
            ]
        );
        AgencyDashboardDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Dashboard diary 2 · Soren Keller Fieldfield · Fieldfield'],
            [
                'owner_name' => 'Agency Dashboard diary 2 · Soren Keller Fieldfield · Fieldfield',
                'location_name' => 'Soren Keller Fieldfield',
                'entry_body' => 'Agency Dashboard diary 2 · Soren Keller Fieldfield · Fieldfield is a professional services row for Fieldfield in Dublin, Ireland. The amount on this row is 3021.00 EUR. It belongs on the Diary · Fieldfield book and is not reused by another application.',
                'attachment_ref' => 'Dublin File reference 2',
                'diary_note' => 'Agency Dashboard diary 2 · Soren Keller Fieldfield · Fieldfield is a professional services row for Fieldfield in Dublin, Ireland. The amount on this row is 3021.00 EUR. It belongs on the Diary · Fieldfield book and is not reused by another application.',
                'happened_on' => '2026-12-12'
            ]
        );
        AgencyDashboardDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Dashboard diary 3 · Petra Lind Fieldfield · Fieldfield'],
            [
                'owner_name' => 'Agency Dashboard diary 3 · Petra Lind Fieldfield · Fieldfield',
                'location_name' => 'Petra Lind Fieldfield',
                'entry_body' => 'Agency Dashboard diary 3 · Petra Lind Fieldfield · Fieldfield is a professional services row for Fieldfield in Dublin, Ireland. The amount on this row is 3045.00 EUR. It belongs on the Diary · Fieldfield book and is not reused by another application.',
                'attachment_ref' => 'Dublin File reference 3',
                'diary_note' => 'Agency Dashboard diary 3 · Petra Lind Fieldfield · Fieldfield is a professional services row for Fieldfield in Dublin, Ireland. The amount on this row is 3045.00 EUR. It belongs on the Diary · Fieldfield book and is not reused by another application.',
                'happened_on' => '2026-12-13'
            ]
        );
        AgencyDashboardDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Dashboard diary 4 · Nolan Keller Fieldfield · Fieldfield'],
            [
                'owner_name' => 'Agency Dashboard diary 4 · Nolan Keller Fieldfield · Fieldfield',
                'location_name' => 'Nolan Keller Fieldfield',
                'entry_body' => 'Agency Dashboard diary 4 · Nolan Keller Fieldfield · Fieldfield is a professional services row for Fieldfield in Dublin, Ireland. The amount on this row is 3069.00 EUR. It belongs on the Diary · Fieldfield book and is not reused by another application.',
                'attachment_ref' => 'Dublin File reference 4',
                'diary_note' => 'Agency Dashboard diary 4 · Nolan Keller Fieldfield · Fieldfield is a professional services row for Fieldfield in Dublin, Ireland. The amount on this row is 3069.00 EUR. It belongs on the Diary · Fieldfield book and is not reused by another application.',
                'happened_on' => '2026-12-14'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'agency-dashboard-open'],
            [
                'title' => 'How Fieldfield opens Agency Dashboard',
                'excerpt' => 'In Dublin, Fieldfield runs Agency Dashboard as the daily book of the office, from the first quote to the paid invoice.',
                'body' => 'Fieldfield in Dublin runs Agency Dashboard from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'agency-dashboard-monday'],
            [
                'title' => 'Agency Dashboard Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Agency Dashboard, then Money · Fieldfield, then Diary · Fieldfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
