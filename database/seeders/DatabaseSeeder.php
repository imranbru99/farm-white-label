<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FarmWhiteLabelRecord;
use App\Models\FarmWhiteLabelParty;
use App\Models\FarmWhiteLabelCash;
use App\Models\FarmWhiteLabelCrew;
use App\Models\FarmWhiteLabelSupply;
use App\Models\FarmWhiteLabelDiary;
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
                'name' => 'Juniperpost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25400000536',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@farm-white-label.test'],
            [
                'name' => 'Amara Mwangi Juniperpost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+254000005361',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@farm-white-label.test'],
            [
                'name' => 'Chika Okeke Juniperpost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+254000005362',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Juniperpost',
            'legal_name' => 'Juniperpost Farm White Label',
            'tagline' => 'Farm White Label in Nairobi',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Kenya',
            'city' => 'Nairobi',
            'currency' => 'KES',
            'address' => '636 Kenyatta Avenue, Nairobi, Kenya',
            'timezone' => 'Africa/Nairobi',
            'locale' => 'en_KE',
            'company_phone' => '+25400000536',
            'company_email' => 'hello@farm-white-label.test',
            'whatsapp' => '25400000536',
            'service_area' => 'Nairobi, Kenya',
            'tax_name' => 'VAT',
            'tax_rate' => '16',
            'invoice_prefix' => 'JUNI-0536',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FarmWhiteLabelRecord::query()->updateOrCreate(
            ['field_code' => 'Farm White Label record 1 · Amara Mwangi Juniperpost · Juniperpost'],
            [
                'field_code' => 'Farm White Label record 1 · Amara Mwangi Juniperpost · Juniperpost',
                'crop_name' => 'Amara Mwangi Juniperpost',
                'field_note' => 'Farm White Label record 1 · Amara Mwangi Juniperpost · Juniperpost is a agriculture row for Juniperpost in Nairobi, Kenya. The amount on this row is 624.00 KES. It belongs on the Farm White Label book and is not reused by another application.',
                'reference_code' => 'Nairobi Reference 1',
                'window_start' => '2026-12-24 08:15:00',
                'external_ref' => 'Nairobi External reference 1'
            ]
        );
        FarmWhiteLabelRecord::query()->updateOrCreate(
            ['field_code' => 'Farm White Label record 2 · Chika Okeke Juniperpost · Juniperpost'],
            [
                'field_code' => 'Farm White Label record 2 · Chika Okeke Juniperpost · Juniperpost',
                'crop_name' => 'Chika Okeke Juniperpost',
                'field_note' => 'Farm White Label record 2 · Chika Okeke Juniperpost · Juniperpost is a agriculture row for Juniperpost in Nairobi, Kenya. The amount on this row is 648.00 KES. It belongs on the Farm White Label book and is not reused by another application.',
                'reference_code' => 'Nairobi Reference 2',
                'window_start' => '2026-12-25 09:15:00',
                'external_ref' => 'Nairobi External reference 2'
            ]
        );
        FarmWhiteLabelRecord::query()->updateOrCreate(
            ['field_code' => 'Farm White Label record 3 · Kwame Mwangi Juniperpost · Juniperpost'],
            [
                'field_code' => 'Farm White Label record 3 · Kwame Mwangi Juniperpost · Juniperpost',
                'crop_name' => 'Kwame Mwangi Juniperpost',
                'field_note' => 'Farm White Label record 3 · Kwame Mwangi Juniperpost · Juniperpost is a agriculture row for Juniperpost in Nairobi, Kenya. The amount on this row is 672.00 KES. It belongs on the Farm White Label book and is not reused by another application.',
                'reference_code' => 'Nairobi Reference 3',
                'window_start' => '2026-12-26 10:15:00',
                'external_ref' => 'Nairobi External reference 3'
            ]
        );
        FarmWhiteLabelRecord::query()->updateOrCreate(
            ['field_code' => 'Farm White Label record 4 · Amina Okeke Juniperpost · Juniperpost'],
            [
                'field_code' => 'Farm White Label record 4 · Amina Okeke Juniperpost · Juniperpost',
                'crop_name' => 'Amina Okeke Juniperpost',
                'field_note' => 'Farm White Label record 4 · Amina Okeke Juniperpost · Juniperpost is a agriculture row for Juniperpost in Nairobi, Kenya. The amount on this row is 696.00 KES. It belongs on the Farm White Label book and is not reused by another application.',
                'reference_code' => 'Nairobi Reference 4',
                'window_start' => '2026-12-27 11:15:00',
                'external_ref' => 'Nairobi External reference 4'
            ]
        );
        FarmWhiteLabelParty::query()->updateOrCreate(
            ['account_name' => 'Farm White Label party 1 · Jelani Mwangi Juniperpost · Juniperpost'],
            [
                'account_name' => 'Farm White Label party 1 · Jelani Mwangi Juniperpost · Juniperpost',
                'contact_name' => 'Jelani Mwangi Juniperpost',
                'account_note' => 'Farm White Label party 1 · Jelani Mwangi Juniperpost · Juniperpost is a agriculture row for Juniperpost in Nairobi, Kenya. The amount on this row is 635.00 KES. It belongs on the Accounts · Farm White Label book and is not reused by another application.',
                'owner_name' => 'Jelani Mwangi Juniperpost',
                'money_amount' => 635.00,
                'tax_amount' => 635.00
            ]
        );
        FarmWhiteLabelParty::query()->updateOrCreate(
            ['account_name' => 'Farm White Label party 2 · Zuri Okeke Juniperpost · Juniperpost'],
            [
                'account_name' => 'Farm White Label party 2 · Zuri Okeke Juniperpost · Juniperpost',
                'contact_name' => 'Zuri Okeke Juniperpost',
                'account_note' => 'Farm White Label party 2 · Zuri Okeke Juniperpost · Juniperpost is a agriculture row for Juniperpost in Nairobi, Kenya. The amount on this row is 659.00 KES. It belongs on the Accounts · Farm White Label book and is not reused by another application.',
                'owner_name' => 'Zuri Okeke Juniperpost',
                'money_amount' => 659.00,
                'tax_amount' => 659.00
            ]
        );
        FarmWhiteLabelParty::query()->updateOrCreate(
            ['account_name' => 'Farm White Label party 3 · Kofi Mwangi Juniperpost · Juniperpost'],
            [
                'account_name' => 'Farm White Label party 3 · Kofi Mwangi Juniperpost · Juniperpost',
                'contact_name' => 'Kofi Mwangi Juniperpost',
                'account_note' => 'Farm White Label party 3 · Kofi Mwangi Juniperpost · Juniperpost is a agriculture row for Juniperpost in Nairobi, Kenya. The amount on this row is 683.00 KES. It belongs on the Accounts · Farm White Label book and is not reused by another application.',
                'owner_name' => 'Kofi Mwangi Juniperpost',
                'money_amount' => 683.00,
                'tax_amount' => 683.00
            ]
        );
        FarmWhiteLabelParty::query()->updateOrCreate(
            ['account_name' => 'Farm White Label party 4 · Ayo Okeke Juniperpost · Juniperpost'],
            [
                'account_name' => 'Farm White Label party 4 · Ayo Okeke Juniperpost · Juniperpost',
                'contact_name' => 'Ayo Okeke Juniperpost',
                'account_note' => 'Farm White Label party 4 · Ayo Okeke Juniperpost · Juniperpost is a agriculture row for Juniperpost in Nairobi, Kenya. The amount on this row is 707.00 KES. It belongs on the Accounts · Farm White Label book and is not reused by another application.',
                'owner_name' => 'Ayo Okeke Juniperpost',
                'money_amount' => 707.00,
                'tax_amount' => 707.00
            ]
        );
        FarmWhiteLabelCash::query()->updateOrCreate(
            ['money_title' => 'Farm White Label cash 1 · Imani Mwangi Juniperpost · Juniperpost'],
            [
                'money_title' => 'Farm White Label cash 1 · Imani Mwangi Juniperpost · Juniperpost',
                'issued_on' => '2026-12-24',
                'net_amount' => 646.00,
                'money_state' => 'draft',
                'late_fee' => 646.00,
                'money_note' => 'Farm White Label cash 1 · Imani Mwangi Juniperpost · Juniperpost is a agriculture row for Juniperpost in Nairobi, Kenya. The amount on this row is 646.00 KES. It belongs on the Money · Juniperpost book and is not reused by another application.'
            ]
        );
        FarmWhiteLabelCash::query()->updateOrCreate(
            ['money_title' => 'Farm White Label cash 2 · Thabo Okeke Juniperpost · Juniperpost'],
            [
                'money_title' => 'Farm White Label cash 2 · Thabo Okeke Juniperpost · Juniperpost',
                'issued_on' => '2026-12-25',
                'net_amount' => 670.00,
                'money_state' => 'sent',
                'late_fee' => 670.00,
                'money_note' => 'Farm White Label cash 2 · Thabo Okeke Juniperpost · Juniperpost is a agriculture row for Juniperpost in Nairobi, Kenya. The amount on this row is 670.00 KES. It belongs on the Money · Juniperpost book and is not reused by another application.'
            ]
        );
        FarmWhiteLabelCash::query()->updateOrCreate(
            ['money_title' => 'Farm White Label cash 3 · Nia Mwangi Juniperpost · Juniperpost'],
            [
                'money_title' => 'Farm White Label cash 3 · Nia Mwangi Juniperpost · Juniperpost',
                'issued_on' => '2026-12-26',
                'net_amount' => 694.00,
                'money_state' => 'partial',
                'late_fee' => 694.00,
                'money_note' => 'Farm White Label cash 3 · Nia Mwangi Juniperpost · Juniperpost is a agriculture row for Juniperpost in Nairobi, Kenya. The amount on this row is 694.00 KES. It belongs on the Money · Juniperpost book and is not reused by another application.'
            ]
        );
        FarmWhiteLabelCash::query()->updateOrCreate(
            ['money_title' => 'Farm White Label cash 4 · Sefu Okeke Juniperpost · Juniperpost'],
            [
                'money_title' => 'Farm White Label cash 4 · Sefu Okeke Juniperpost · Juniperpost',
                'issued_on' => '2026-12-27',
                'net_amount' => 718.00,
                'money_state' => 'paid',
                'late_fee' => 718.00,
                'money_note' => 'Farm White Label cash 4 · Sefu Okeke Juniperpost · Juniperpost is a agriculture row for Juniperpost in Nairobi, Kenya. The amount on this row is 718.00 KES. It belongs on the Money · Juniperpost book and is not reused by another application.'
            ]
        );
        FarmWhiteLabelCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm White Label crew 1 · Amara Mwangi Juniperpost · Juniperpost'],
            [
                'crew_name' => 'Farm White Label crew 1 · Amara Mwangi Juniperpost · Juniperpost',
                'shift_name' => 'open',
                'hired_on' => '2026-12-24',
                'skill_name' => 'Amara Mwangi Juniperpost',
                'badge_code' => 'Nairobi Badge 1',
                'crew_note' => 'Farm White Label crew 1 · Amara Mwangi Juniperpost · Juniperpost is a agriculture row for Juniperpost in Nairobi, Kenya. The amount on this row is 657.00 KES. It belongs on the Crew · Nairobi book and is not reused by another application.'
            ]
        );
        FarmWhiteLabelCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm White Label crew 2 · Chika Okeke Juniperpost · Juniperpost'],
            [
                'crew_name' => 'Farm White Label crew 2 · Chika Okeke Juniperpost · Juniperpost',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-25',
                'skill_name' => 'Chika Okeke Juniperpost',
                'badge_code' => 'Nairobi Badge 2',
                'crew_note' => 'Farm White Label crew 2 · Chika Okeke Juniperpost · Juniperpost is a agriculture row for Juniperpost in Nairobi, Kenya. The amount on this row is 681.00 KES. It belongs on the Crew · Nairobi book and is not reused by another application.'
            ]
        );
        FarmWhiteLabelCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm White Label crew 3 · Kwame Mwangi Juniperpost · Juniperpost'],
            [
                'crew_name' => 'Farm White Label crew 3 · Kwame Mwangi Juniperpost · Juniperpost',
                'shift_name' => 'close',
                'hired_on' => '2026-12-26',
                'skill_name' => 'Kwame Mwangi Juniperpost',
                'badge_code' => 'Nairobi Badge 3',
                'crew_note' => 'Farm White Label crew 3 · Kwame Mwangi Juniperpost · Juniperpost is a agriculture row for Juniperpost in Nairobi, Kenya. The amount on this row is 705.00 KES. It belongs on the Crew · Nairobi book and is not reused by another application.'
            ]
        );
        FarmWhiteLabelCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm White Label crew 4 · Amina Okeke Juniperpost · Juniperpost'],
            [
                'crew_name' => 'Farm White Label crew 4 · Amina Okeke Juniperpost · Juniperpost',
                'shift_name' => 'night',
                'hired_on' => '2026-12-27',
                'skill_name' => 'Amina Okeke Juniperpost',
                'badge_code' => 'Nairobi Badge 4',
                'crew_note' => 'Farm White Label crew 4 · Amina Okeke Juniperpost · Juniperpost is a agriculture row for Juniperpost in Nairobi, Kenya. The amount on this row is 729.00 KES. It belongs on the Crew · Nairobi book and is not reused by another application.'
            ]
        );
        FarmWhiteLabelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm White Label supply 1 · Jelani Mwangi Juniperpost · Juniperpost'],
            [
                'supplier_name' => 'Farm White Label supply 1 · Jelani Mwangi Juniperpost · Juniperpost',
                'sku_code' => 'Nairobi Supplier SKU 1',
                'preferred' => true,
                'min_order' => 88,
                'contract_until' => '2026-12-24',
                'quality_ok' => true
            ]
        );
        FarmWhiteLabelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm White Label supply 2 · Zuri Okeke Juniperpost · Juniperpost'],
            [
                'supplier_name' => 'Farm White Label supply 2 · Zuri Okeke Juniperpost · Juniperpost',
                'sku_code' => 'Nairobi Supplier SKU 2',
                'preferred' => false,
                'min_order' => 3,
                'contract_until' => '2026-12-25',
                'quality_ok' => false
            ]
        );
        FarmWhiteLabelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm White Label supply 3 · Kofi Mwangi Juniperpost · Juniperpost'],
            [
                'supplier_name' => 'Farm White Label supply 3 · Kofi Mwangi Juniperpost · Juniperpost',
                'sku_code' => 'Nairobi Supplier SKU 3',
                'preferred' => true,
                'min_order' => 8,
                'contract_until' => '2026-12-26',
                'quality_ok' => true
            ]
        );
        FarmWhiteLabelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm White Label supply 4 · Ayo Okeke Juniperpost · Juniperpost'],
            [
                'supplier_name' => 'Farm White Label supply 4 · Ayo Okeke Juniperpost · Juniperpost',
                'sku_code' => 'Nairobi Supplier SKU 4',
                'preferred' => false,
                'min_order' => 13,
                'contract_until' => '2026-12-27',
                'quality_ok' => false
            ]
        );
        FarmWhiteLabelDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm White Label diary 1 · Imani Mwangi Juniperpost · Juniperpost'],
            [
                'entry_title' => 'Farm White Label diary 1 · Imani Mwangi Juniperpost · Juniperpost',
                'owner_name' => 'Imani Mwangi Juniperpost',
                'location_name' => 'Imani Mwangi Juniperpost',
                'follow_up_on' => '2026-12-24',
                'witness_name' => 'Imani Mwangi Juniperpost',
                'cost_impact' => 679.00
            ]
        );
        FarmWhiteLabelDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm White Label diary 2 · Thabo Okeke Juniperpost · Juniperpost'],
            [
                'entry_title' => 'Farm White Label diary 2 · Thabo Okeke Juniperpost · Juniperpost',
                'owner_name' => 'Thabo Okeke Juniperpost',
                'location_name' => 'Thabo Okeke Juniperpost',
                'follow_up_on' => '2026-12-25',
                'witness_name' => 'Thabo Okeke Juniperpost',
                'cost_impact' => 703.00
            ]
        );
        FarmWhiteLabelDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm White Label diary 3 · Nia Mwangi Juniperpost · Juniperpost'],
            [
                'entry_title' => 'Farm White Label diary 3 · Nia Mwangi Juniperpost · Juniperpost',
                'owner_name' => 'Nia Mwangi Juniperpost',
                'location_name' => 'Nia Mwangi Juniperpost',
                'follow_up_on' => '2026-12-26',
                'witness_name' => 'Nia Mwangi Juniperpost',
                'cost_impact' => 727.00
            ]
        );
        FarmWhiteLabelDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm White Label diary 4 · Sefu Okeke Juniperpost · Juniperpost'],
            [
                'entry_title' => 'Farm White Label diary 4 · Sefu Okeke Juniperpost · Juniperpost',
                'owner_name' => 'Sefu Okeke Juniperpost',
                'location_name' => 'Sefu Okeke Juniperpost',
                'follow_up_on' => '2026-12-27',
                'witness_name' => 'Sefu Okeke Juniperpost',
                'cost_impact' => 751.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'farm-white-label-open'],
            [
                'title' => 'How Juniperpost opens Farm White Label',
                'excerpt' => 'For agriculture in Nairobi, Juniperpost uses Farm White Label instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Juniperpost in Nairobi runs Farm White Label from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'farm-white-label-monday'],
            [
                'title' => 'Farm White Label Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Farm White Label, then Money · Juniperpost, then Diary · Juniperpost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
