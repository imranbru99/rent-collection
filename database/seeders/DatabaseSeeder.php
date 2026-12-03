<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RentCollectionRecord;
use App\Models\RentCollectionParty;
use App\Models\RentCollectionCash;
use App\Models\RentCollectionCrew;
use App\Models\RentCollectionSupply;
use App\Models\RentCollectionDiary;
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
                'name' => 'Cedartable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8100000403',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@rent-collection.test'],
            [
                'name' => 'Hana Park Cedartable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+81000004031',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@rent-collection.test'],
            [
                'name' => 'Kenji Kim Cedartable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+81000004032',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cedartable',
            'legal_name' => 'Cedartable Rent Collection',
            'tagline' => 'Rent Collection in Osaka',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Japan',
            'city' => 'Osaka',
            'currency' => 'JPY',
            'address' => '503 Midosuji, Osaka, Japan',
            'timezone' => 'Asia/Tokyo',
            'locale' => 'ja_JP',
            'company_phone' => '+8100000403',
            'company_email' => 'hello@rent-collection.test',
            'whatsapp' => '8100000403',
            'service_area' => 'Osaka, Japan',
            'tax_name' => 'Consumption tax',
            'tax_rate' => '10',
            'invoice_prefix' => 'CEDA-0403',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RentCollectionRecord::query()->updateOrCreate(
            ['property_code' => 'Rent Collection record 1 · Hana Park Cedartable · Cedartable'],
            [
                'property_code' => 'Rent Collection record 1 · Hana Park Cedartable · Cedartable',
                'address_line' => 'Osaka Address 1',
                'agent_name' => 'Hana Park Cedartable',
                'opened_on' => '2026-12-26',
                'due_on' => '2026-12-26',
                'sequence_no' => 45
            ]
        );
        RentCollectionRecord::query()->updateOrCreate(
            ['property_code' => 'Rent Collection record 2 · Kenji Kim Cedartable · Cedartable'],
            [
                'property_code' => 'Rent Collection record 2 · Kenji Kim Cedartable · Cedartable',
                'address_line' => 'Osaka Address 2',
                'agent_name' => 'Kenji Kim Cedartable',
                'opened_on' => '2026-12-27',
                'due_on' => '2026-12-27',
                'sequence_no' => 50
            ]
        );
        RentCollectionRecord::query()->updateOrCreate(
            ['property_code' => 'Rent Collection record 3 · Mei Park Cedartable · Cedartable'],
            [
                'property_code' => 'Rent Collection record 3 · Mei Park Cedartable · Cedartable',
                'address_line' => 'Osaka Address 3',
                'agent_name' => 'Mei Park Cedartable',
                'opened_on' => '2026-12-01',
                'due_on' => '2026-12-01',
                'sequence_no' => 55
            ]
        );
        RentCollectionRecord::query()->updateOrCreate(
            ['property_code' => 'Rent Collection record 4 · Sora Kim Cedartable · Cedartable'],
            [
                'property_code' => 'Rent Collection record 4 · Sora Kim Cedartable · Cedartable',
                'address_line' => 'Osaka Address 4',
                'agent_name' => 'Sora Kim Cedartable',
                'opened_on' => '2026-12-02',
                'due_on' => '2026-12-02',
                'sequence_no' => 60
            ]
        );
        RentCollectionParty::query()->updateOrCreate(
            ['account_name' => 'Rent Collection party 1 · Minh Park Cedartable · Cedartable'],
            [
                'account_name' => 'Rent Collection party 1 · Minh Park Cedartable · Cedartable',
                'contact_name' => 'Minh Park Cedartable',
                'since_on' => '2026-12-26',
                'due_on' => '2026-12-26',
                'priority_band' => 'low',
                'external_ref' => 'Osaka External reference 1'
            ]
        );
        RentCollectionParty::query()->updateOrCreate(
            ['account_name' => 'Rent Collection party 2 · Aya Kim Cedartable · Cedartable'],
            [
                'account_name' => 'Rent Collection party 2 · Aya Kim Cedartable · Cedartable',
                'contact_name' => 'Aya Kim Cedartable',
                'since_on' => '2026-12-27',
                'due_on' => '2026-12-27',
                'priority_band' => 'normal',
                'external_ref' => 'Osaka External reference 2'
            ]
        );
        RentCollectionParty::query()->updateOrCreate(
            ['account_name' => 'Rent Collection party 3 · Wei Park Cedartable · Cedartable'],
            [
                'account_name' => 'Rent Collection party 3 · Wei Park Cedartable · Cedartable',
                'contact_name' => 'Wei Park Cedartable',
                'since_on' => '2026-12-01',
                'due_on' => '2026-12-01',
                'priority_band' => 'high',
                'external_ref' => 'Osaka External reference 3'
            ]
        );
        RentCollectionParty::query()->updateOrCreate(
            ['account_name' => 'Rent Collection party 4 · Haruto Kim Cedartable · Cedartable'],
            [
                'account_name' => 'Rent Collection party 4 · Haruto Kim Cedartable · Cedartable',
                'contact_name' => 'Haruto Kim Cedartable',
                'since_on' => '2026-12-02',
                'due_on' => '2026-12-02',
                'priority_band' => 'urgent',
                'external_ref' => 'Osaka External reference 4'
            ]
        );
        RentCollectionCash::query()->updateOrCreate(
            ['reference_code' => 'Rent Collection cash 1 · Linh Park Cedartable · Cedartable'],
            [
                'reference_code' => 'Rent Collection cash 1 · Linh Park Cedartable · Cedartable',
                'money_note' => 'Rent Collection cash 1 · Linh Park Cedartable · Cedartable is a real estate row for Cedartable in Osaka, Japan. The amount on this row is 2919.00 JPY. It belongs on the Money · Cedartable book and is not reused by another application.',
                'net_amount' => 2919.00,
                'tax_amount' => 2919.00,
                'paid_amount' => 2919.00,
                'method_name' => 'cash'
            ]
        );
        RentCollectionCash::query()->updateOrCreate(
            ['reference_code' => 'Rent Collection cash 2 · Jiwoo Kim Cedartable · Cedartable'],
            [
                'reference_code' => 'Rent Collection cash 2 · Jiwoo Kim Cedartable · Cedartable',
                'money_note' => 'Rent Collection cash 2 · Jiwoo Kim Cedartable · Cedartable is a real estate row for Cedartable in Osaka, Japan. The amount on this row is 2943.00 JPY. It belongs on the Money · Cedartable book and is not reused by another application.',
                'net_amount' => 2943.00,
                'tax_amount' => 2943.00,
                'paid_amount' => 2943.00,
                'method_name' => 'card'
            ]
        );
        RentCollectionCash::query()->updateOrCreate(
            ['reference_code' => 'Rent Collection cash 3 · An Park Cedartable · Cedartable'],
            [
                'reference_code' => 'Rent Collection cash 3 · An Park Cedartable · Cedartable',
                'money_note' => 'Rent Collection cash 3 · An Park Cedartable · Cedartable is a real estate row for Cedartable in Osaka, Japan. The amount on this row is 2967.00 JPY. It belongs on the Money · Cedartable book and is not reused by another application.',
                'net_amount' => 2967.00,
                'tax_amount' => 2967.00,
                'paid_amount' => 2967.00,
                'method_name' => 'transfer'
            ]
        );
        RentCollectionCash::query()->updateOrCreate(
            ['reference_code' => 'Rent Collection cash 4 · Riku Kim Cedartable · Cedartable'],
            [
                'reference_code' => 'Rent Collection cash 4 · Riku Kim Cedartable · Cedartable',
                'money_note' => 'Rent Collection cash 4 · Riku Kim Cedartable · Cedartable is a real estate row for Cedartable in Osaka, Japan. The amount on this row is 2991.00 JPY. It belongs on the Money · Cedartable book and is not reused by another application.',
                'net_amount' => 2991.00,
                'tax_amount' => 2991.00,
                'paid_amount' => 2991.00,
                'method_name' => 'credit'
            ]
        );
        RentCollectionCrew::query()->updateOrCreate(
            ['phone_no' => 'Rent Collection crew 1 · Hana Park Cedartable · Cedartable'],
            [
                'phone_no' => 'Rent Collection crew 1 · Hana Park Cedartable · Cedartable',
                'hired_on' => '2026-12-26',
                'station_name' => 'Hana Park Cedartable',
                'skill_name' => 'Hana Park Cedartable',
                'review_on' => '2026-12-26',
                'emergency_name' => 'Hana Park Cedartable'
            ]
        );
        RentCollectionCrew::query()->updateOrCreate(
            ['phone_no' => 'Rent Collection crew 2 · Kenji Kim Cedartable · Cedartable'],
            [
                'phone_no' => 'Rent Collection crew 2 · Kenji Kim Cedartable · Cedartable',
                'hired_on' => '2026-12-27',
                'station_name' => 'Kenji Kim Cedartable',
                'skill_name' => 'Kenji Kim Cedartable',
                'review_on' => '2026-12-27',
                'emergency_name' => 'Kenji Kim Cedartable'
            ]
        );
        RentCollectionCrew::query()->updateOrCreate(
            ['phone_no' => 'Rent Collection crew 3 · Mei Park Cedartable · Cedartable'],
            [
                'phone_no' => 'Rent Collection crew 3 · Mei Park Cedartable · Cedartable',
                'hired_on' => '2026-12-01',
                'station_name' => 'Mei Park Cedartable',
                'skill_name' => 'Mei Park Cedartable',
                'review_on' => '2026-12-01',
                'emergency_name' => 'Mei Park Cedartable'
            ]
        );
        RentCollectionCrew::query()->updateOrCreate(
            ['phone_no' => 'Rent Collection crew 4 · Sora Kim Cedartable · Cedartable'],
            [
                'phone_no' => 'Rent Collection crew 4 · Sora Kim Cedartable · Cedartable',
                'hired_on' => '2026-12-02',
                'station_name' => 'Sora Kim Cedartable',
                'skill_name' => 'Sora Kim Cedartable',
                'review_on' => '2026-12-02',
                'emergency_name' => 'Sora Kim Cedartable'
            ]
        );
        RentCollectionSupply::query()->updateOrCreate(
            ['contact_name' => 'Rent Collection supply 1 · Minh Park Cedartable · Cedartable'],
            [
                'contact_name' => 'Rent Collection supply 1 · Minh Park Cedartable · Cedartable',
                'min_order' => 45,
                'quality_ok' => true,
                'currency_code' => 'Osaka Currency 1',
                'last_cost' => 2941.00,
                'next_delivery' => '2026-12-26'
            ]
        );
        RentCollectionSupply::query()->updateOrCreate(
            ['contact_name' => 'Rent Collection supply 2 · Aya Kim Cedartable · Cedartable'],
            [
                'contact_name' => 'Rent Collection supply 2 · Aya Kim Cedartable · Cedartable',
                'min_order' => 50,
                'quality_ok' => false,
                'currency_code' => 'Osaka Currency 2',
                'last_cost' => 2965.00,
                'next_delivery' => '2026-12-27'
            ]
        );
        RentCollectionSupply::query()->updateOrCreate(
            ['contact_name' => 'Rent Collection supply 3 · Wei Park Cedartable · Cedartable'],
            [
                'contact_name' => 'Rent Collection supply 3 · Wei Park Cedartable · Cedartable',
                'min_order' => 55,
                'quality_ok' => true,
                'currency_code' => 'Osaka Currency 3',
                'last_cost' => 2989.00,
                'next_delivery' => '2026-12-01'
            ]
        );
        RentCollectionSupply::query()->updateOrCreate(
            ['contact_name' => 'Rent Collection supply 4 · Haruto Kim Cedartable · Cedartable'],
            [
                'contact_name' => 'Rent Collection supply 4 · Haruto Kim Cedartable · Cedartable',
                'min_order' => 60,
                'quality_ok' => false,
                'currency_code' => 'Osaka Currency 4',
                'last_cost' => 3013.00,
                'next_delivery' => '2026-12-02'
            ]
        );
        RentCollectionDiary::query()->updateOrCreate(
            ['location_name' => 'Rent Collection diary 1 · Linh Park Cedartable · Cedartable'],
            [
                'location_name' => 'Rent Collection diary 1 · Linh Park Cedartable · Cedartable',
                'entry_body' => 'Rent Collection diary 1 · Linh Park Cedartable · Cedartable is a real estate row for Cedartable in Osaka, Japan. The amount on this row is 2952.00 JPY. It belongs on the Diary · Cedartable book and is not reused by another application.',
                'cost_impact' => 2952.00,
                'public_flag' => true,
                'next_step' => 'Osaka Next step 1',
                'diary_note' => 'Rent Collection diary 1 · Linh Park Cedartable · Cedartable is a real estate row for Cedartable in Osaka, Japan. The amount on this row is 2952.00 JPY. It belongs on the Diary · Cedartable book and is not reused by another application.'
            ]
        );
        RentCollectionDiary::query()->updateOrCreate(
            ['location_name' => 'Rent Collection diary 2 · Jiwoo Kim Cedartable · Cedartable'],
            [
                'location_name' => 'Rent Collection diary 2 · Jiwoo Kim Cedartable · Cedartable',
                'entry_body' => 'Rent Collection diary 2 · Jiwoo Kim Cedartable · Cedartable is a real estate row for Cedartable in Osaka, Japan. The amount on this row is 2976.00 JPY. It belongs on the Diary · Cedartable book and is not reused by another application.',
                'cost_impact' => 2976.00,
                'public_flag' => false,
                'next_step' => 'Osaka Next step 2',
                'diary_note' => 'Rent Collection diary 2 · Jiwoo Kim Cedartable · Cedartable is a real estate row for Cedartable in Osaka, Japan. The amount on this row is 2976.00 JPY. It belongs on the Diary · Cedartable book and is not reused by another application.'
            ]
        );
        RentCollectionDiary::query()->updateOrCreate(
            ['location_name' => 'Rent Collection diary 3 · An Park Cedartable · Cedartable'],
            [
                'location_name' => 'Rent Collection diary 3 · An Park Cedartable · Cedartable',
                'entry_body' => 'Rent Collection diary 3 · An Park Cedartable · Cedartable is a real estate row for Cedartable in Osaka, Japan. The amount on this row is 3000.00 JPY. It belongs on the Diary · Cedartable book and is not reused by another application.',
                'cost_impact' => 3000.00,
                'public_flag' => true,
                'next_step' => 'Osaka Next step 3',
                'diary_note' => 'Rent Collection diary 3 · An Park Cedartable · Cedartable is a real estate row for Cedartable in Osaka, Japan. The amount on this row is 3000.00 JPY. It belongs on the Diary · Cedartable book and is not reused by another application.'
            ]
        );
        RentCollectionDiary::query()->updateOrCreate(
            ['location_name' => 'Rent Collection diary 4 · Riku Kim Cedartable · Cedartable'],
            [
                'location_name' => 'Rent Collection diary 4 · Riku Kim Cedartable · Cedartable',
                'entry_body' => 'Rent Collection diary 4 · Riku Kim Cedartable · Cedartable is a real estate row for Cedartable in Osaka, Japan. The amount on this row is 3024.00 JPY. It belongs on the Diary · Cedartable book and is not reused by another application.',
                'cost_impact' => 3024.00,
                'public_flag' => false,
                'next_step' => 'Osaka Next step 4',
                'diary_note' => 'Rent Collection diary 4 · Riku Kim Cedartable · Cedartable is a real estate row for Cedartable in Osaka, Japan. The amount on this row is 3024.00 JPY. It belongs on the Diary · Cedartable book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'rent-collection-open'],
            [
                'title' => 'How Cedartable opens Rent Collection',
                'excerpt' => 'Cedartable keeps Rent Collection on one screen so a real estate team in Osaka can see jobs, stock, and cash together.',
                'body' => 'Cedartable in Osaka runs Rent Collection from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'rent-collection-monday'],
            [
                'title' => 'Rent Collection Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Rent Collection, then Money · Cedartable, then Diary · Cedartable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
