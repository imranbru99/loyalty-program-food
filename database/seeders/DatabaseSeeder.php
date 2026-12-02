<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\LoyaltyProgramFoodRecord;
use App\Models\LoyaltyProgramFoodParty;
use App\Models\LoyaltyProgramFoodCash;
use App\Models\LoyaltyProgramFoodCrew;
use App\Models\LoyaltyProgramFoodSupply;
use App\Models\LoyaltyProgramFoodDiary;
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
                'name' => 'Vividworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+100000098',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@loyalty-program-food.test'],
            [
                'name' => 'Mateo Fernandes Vividworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+1000000981',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@loyalty-program-food.test'],
            [
                'name' => 'Sofia Ibarra Vividworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+1000000982',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Vividworks',
            'legal_name' => 'Vividworks Loyalty Program Food',
            'tagline' => 'Loyalty Program Food in Austin',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United States',
            'city' => 'Austin',
            'currency' => 'USD',
            'address' => '198 Congress Avenue, Austin, United States',
            'timezone' => 'America/Chicago',
            'locale' => 'en_US',
            'company_phone' => '+100000098',
            'company_email' => 'hello@loyalty-program-food.test',
            'whatsapp' => '100000098',
            'service_area' => 'Austin, United States',
            'tax_name' => 'Sales tax',
            'tax_rate' => '8.25',
            'invoice_prefix' => 'VIVI-0098',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                LoyaltyProgramFoodRecord::query()->updateOrCreate(
            ['member_code' => 'Loyalty Program Food record 1 · Mateo Fernandes Vividworks · Vividworks'],
            [
                'member_code' => 'Loyalty Program Food record 1 · Mateo Fernandes Vividworks · Vividworks',
                'points_balance' => 10,
                'tier_name' => 'guest',
                'reward_ready' => true,
                'opened_on' => '2026-12-18',
                'due_on' => '2026-12-18'
            ]
        );
        LoyaltyProgramFoodRecord::query()->updateOrCreate(
            ['member_code' => 'Loyalty Program Food record 2 · Sofia Ibarra Vividworks · Vividworks'],
            [
                'member_code' => 'Loyalty Program Food record 2 · Sofia Ibarra Vividworks · Vividworks',
                'points_balance' => 15,
                'tier_name' => 'silver',
                'reward_ready' => false,
                'opened_on' => '2026-12-19',
                'due_on' => '2026-12-19'
            ]
        );
        LoyaltyProgramFoodRecord::query()->updateOrCreate(
            ['member_code' => 'Loyalty Program Food record 3 · Camila Fernandes Vividworks · Vividworks'],
            [
                'member_code' => 'Loyalty Program Food record 3 · Camila Fernandes Vividworks · Vividworks',
                'points_balance' => 20,
                'tier_name' => 'gold',
                'reward_ready' => true,
                'opened_on' => '2026-12-20',
                'due_on' => '2026-12-20'
            ]
        );
        LoyaltyProgramFoodRecord::query()->updateOrCreate(
            ['member_code' => 'Loyalty Program Food record 4 · Andre Ibarra Vividworks · Vividworks'],
            [
                'member_code' => 'Loyalty Program Food record 4 · Andre Ibarra Vividworks · Vividworks',
                'points_balance' => 25,
                'tier_name' => 'house',
                'reward_ready' => false,
                'opened_on' => '2026-12-21',
                'due_on' => '2026-12-21'
            ]
        );
        LoyaltyProgramFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Loyalty Program Food party 1 · Lucia Fernandes Vividworks · Vividworks'],
            [
                'guest_name' => 'Loyalty Program Food party 1 · Lucia Fernandes Vividworks · Vividworks',
                'favourite_dish' => 'Austin Favourite dish 1',
                'cover_count' => 10,
                'house_account' => true,
                'tax_amount' => 1913.00,
                'sequence_no' => 10
            ]
        );
        LoyaltyProgramFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Loyalty Program Food party 2 · Diego Ibarra Vividworks · Vividworks'],
            [
                'guest_name' => 'Loyalty Program Food party 2 · Diego Ibarra Vividworks · Vividworks',
                'favourite_dish' => 'Austin Favourite dish 2',
                'cover_count' => 15,
                'house_account' => false,
                'tax_amount' => 1937.00,
                'sequence_no' => 15
            ]
        );
        LoyaltyProgramFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Loyalty Program Food party 3 · Valentina Fernandes Vividworks · Vividworks'],
            [
                'guest_name' => 'Loyalty Program Food party 3 · Valentina Fernandes Vividworks · Vividworks',
                'favourite_dish' => 'Austin Favourite dish 3',
                'cover_count' => 20,
                'house_account' => true,
                'tax_amount' => 1961.00,
                'sequence_no' => 20
            ]
        );
        LoyaltyProgramFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Loyalty Program Food party 4 · Noah Ibarra Vividworks · Vividworks'],
            [
                'guest_name' => 'Loyalty Program Food party 4 · Noah Ibarra Vividworks · Vividworks',
                'favourite_dish' => 'Austin Favourite dish 4',
                'cover_count' => 25,
                'house_account' => false,
                'tax_amount' => 1985.00,
                'sequence_no' => 25
            ]
        );
        LoyaltyProgramFoodCash::query()->updateOrCreate(
            ['money_title' => 'Loyalty Program Food cash 1 · Isabella Fernandes Vividworks · Vividworks'],
            [
                'money_title' => 'Loyalty Program Food cash 1 · Isabella Fernandes Vividworks · Vividworks',
                'due_on' => '2026-12-18',
                'tax_amount' => 1924.00,
                'paid_amount' => 1924.00,
                'currency_code' => 'Austin Currency 1',
                'late_fee' => 1924.00
            ]
        );
        LoyaltyProgramFoodCash::query()->updateOrCreate(
            ['money_title' => 'Loyalty Program Food cash 2 · Leo Ibarra Vividworks · Vividworks'],
            [
                'money_title' => 'Loyalty Program Food cash 2 · Leo Ibarra Vividworks · Vividworks',
                'due_on' => '2026-12-19',
                'tax_amount' => 1948.00,
                'paid_amount' => 1948.00,
                'currency_code' => 'Austin Currency 2',
                'late_fee' => 1948.00
            ]
        );
        LoyaltyProgramFoodCash::query()->updateOrCreate(
            ['money_title' => 'Loyalty Program Food cash 3 · Maya Fernandes Vividworks · Vividworks'],
            [
                'money_title' => 'Loyalty Program Food cash 3 · Maya Fernandes Vividworks · Vividworks',
                'due_on' => '2026-12-20',
                'tax_amount' => 1972.00,
                'paid_amount' => 1972.00,
                'currency_code' => 'Austin Currency 3',
                'late_fee' => 1972.00
            ]
        );
        LoyaltyProgramFoodCash::query()->updateOrCreate(
            ['money_title' => 'Loyalty Program Food cash 4 · Owen Ibarra Vividworks · Vividworks'],
            [
                'money_title' => 'Loyalty Program Food cash 4 · Owen Ibarra Vividworks · Vividworks',
                'due_on' => '2026-12-21',
                'tax_amount' => 1996.00,
                'paid_amount' => 1996.00,
                'currency_code' => 'Austin Currency 4',
                'late_fee' => 1996.00
            ]
        );
        LoyaltyProgramFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Loyalty Program Food crew 1 · Mateo Fernandes Vividworks · Vividworks'],
            [
                'crew_name' => 'Loyalty Program Food crew 1 · Mateo Fernandes Vividworks · Vividworks',
                'hourly_rate' => 1935.00,
                'hours_week' => 10,
                'station_name' => 'Mateo Fernandes Vividworks',
                'overtime_ok' => true,
                'emergency_name' => 'Mateo Fernandes Vividworks'
            ]
        );
        LoyaltyProgramFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Loyalty Program Food crew 2 · Sofia Ibarra Vividworks · Vividworks'],
            [
                'crew_name' => 'Loyalty Program Food crew 2 · Sofia Ibarra Vividworks · Vividworks',
                'hourly_rate' => 1959.00,
                'hours_week' => 15,
                'station_name' => 'Sofia Ibarra Vividworks',
                'overtime_ok' => false,
                'emergency_name' => 'Sofia Ibarra Vividworks'
            ]
        );
        LoyaltyProgramFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Loyalty Program Food crew 3 · Camila Fernandes Vividworks · Vividworks'],
            [
                'crew_name' => 'Loyalty Program Food crew 3 · Camila Fernandes Vividworks · Vividworks',
                'hourly_rate' => 1983.00,
                'hours_week' => 20,
                'station_name' => 'Camila Fernandes Vividworks',
                'overtime_ok' => true,
                'emergency_name' => 'Camila Fernandes Vividworks'
            ]
        );
        LoyaltyProgramFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Loyalty Program Food crew 4 · Andre Ibarra Vividworks · Vividworks'],
            [
                'crew_name' => 'Loyalty Program Food crew 4 · Andre Ibarra Vividworks · Vividworks',
                'hourly_rate' => 2007.00,
                'hours_week' => 25,
                'station_name' => 'Andre Ibarra Vividworks',
                'overtime_ok' => false,
                'emergency_name' => 'Andre Ibarra Vividworks'
            ]
        );
        LoyaltyProgramFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Loyalty Program Food supply 1 · Lucia Fernandes Vividworks · Vividworks'],
            [
                'supplier_name' => 'Loyalty Program Food supply 1 · Lucia Fernandes Vividworks · Vividworks',
                'pack_qty' => 10,
                'contact_name' => 'Lucia Fernandes Vividworks',
                'warehouse_name' => 'Lucia Fernandes Vividworks',
                'supply_note' => 'Loyalty Program Food supply 1 · Lucia Fernandes Vividworks · Vividworks is a restaurant row for Vividworks in Austin, United States. The amount on this row is 1946.00 USD. It belongs on the Suppliers · Loyalty Program Food book and is not reused by another application.',
                'currency_code' => 'Austin Currency 1'
            ]
        );
        LoyaltyProgramFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Loyalty Program Food supply 2 · Diego Ibarra Vividworks · Vividworks'],
            [
                'supplier_name' => 'Loyalty Program Food supply 2 · Diego Ibarra Vividworks · Vividworks',
                'pack_qty' => 15,
                'contact_name' => 'Diego Ibarra Vividworks',
                'warehouse_name' => 'Diego Ibarra Vividworks',
                'supply_note' => 'Loyalty Program Food supply 2 · Diego Ibarra Vividworks · Vividworks is a restaurant row for Vividworks in Austin, United States. The amount on this row is 1970.00 USD. It belongs on the Suppliers · Loyalty Program Food book and is not reused by another application.',
                'currency_code' => 'Austin Currency 2'
            ]
        );
        LoyaltyProgramFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Loyalty Program Food supply 3 · Valentina Fernandes Vividworks · Vividworks'],
            [
                'supplier_name' => 'Loyalty Program Food supply 3 · Valentina Fernandes Vividworks · Vividworks',
                'pack_qty' => 20,
                'contact_name' => 'Valentina Fernandes Vividworks',
                'warehouse_name' => 'Valentina Fernandes Vividworks',
                'supply_note' => 'Loyalty Program Food supply 3 · Valentina Fernandes Vividworks · Vividworks is a restaurant row for Vividworks in Austin, United States. The amount on this row is 1994.00 USD. It belongs on the Suppliers · Loyalty Program Food book and is not reused by another application.',
                'currency_code' => 'Austin Currency 3'
            ]
        );
        LoyaltyProgramFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Loyalty Program Food supply 4 · Noah Ibarra Vividworks · Vividworks'],
            [
                'supplier_name' => 'Loyalty Program Food supply 4 · Noah Ibarra Vividworks · Vividworks',
                'pack_qty' => 25,
                'contact_name' => 'Noah Ibarra Vividworks',
                'warehouse_name' => 'Noah Ibarra Vividworks',
                'supply_note' => 'Loyalty Program Food supply 4 · Noah Ibarra Vividworks · Vividworks is a restaurant row for Vividworks in Austin, United States. The amount on this row is 2018.00 USD. It belongs on the Suppliers · Loyalty Program Food book and is not reused by another application.',
                'currency_code' => 'Austin Currency 4'
            ]
        );
        LoyaltyProgramFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Loyalty Program Food diary 1 · Isabella Fernandes Vividworks · Vividworks'],
            [
                'entry_title' => 'Loyalty Program Food diary 1 · Isabella Fernandes Vividworks · Vividworks',
                'location_name' => 'Isabella Fernandes Vividworks',
                'follow_up_on' => '2026-12-18',
                'witness_name' => 'Isabella Fernandes Vividworks',
                'minutes_spent' => 10,
                'diary_note' => 'Loyalty Program Food diary 1 · Isabella Fernandes Vividworks · Vividworks is a restaurant row for Vividworks in Austin, United States. The amount on this row is 1957.00 USD. It belongs on the Diary · Vividworks book and is not reused by another application.'
            ]
        );
        LoyaltyProgramFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Loyalty Program Food diary 2 · Leo Ibarra Vividworks · Vividworks'],
            [
                'entry_title' => 'Loyalty Program Food diary 2 · Leo Ibarra Vividworks · Vividworks',
                'location_name' => 'Leo Ibarra Vividworks',
                'follow_up_on' => '2026-12-19',
                'witness_name' => 'Leo Ibarra Vividworks',
                'minutes_spent' => 15,
                'diary_note' => 'Loyalty Program Food diary 2 · Leo Ibarra Vividworks · Vividworks is a restaurant row for Vividworks in Austin, United States. The amount on this row is 1981.00 USD. It belongs on the Diary · Vividworks book and is not reused by another application.'
            ]
        );
        LoyaltyProgramFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Loyalty Program Food diary 3 · Maya Fernandes Vividworks · Vividworks'],
            [
                'entry_title' => 'Loyalty Program Food diary 3 · Maya Fernandes Vividworks · Vividworks',
                'location_name' => 'Maya Fernandes Vividworks',
                'follow_up_on' => '2026-12-20',
                'witness_name' => 'Maya Fernandes Vividworks',
                'minutes_spent' => 20,
                'diary_note' => 'Loyalty Program Food diary 3 · Maya Fernandes Vividworks · Vividworks is a restaurant row for Vividworks in Austin, United States. The amount on this row is 2005.00 USD. It belongs on the Diary · Vividworks book and is not reused by another application.'
            ]
        );
        LoyaltyProgramFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Loyalty Program Food diary 4 · Owen Ibarra Vividworks · Vividworks'],
            [
                'entry_title' => 'Loyalty Program Food diary 4 · Owen Ibarra Vividworks · Vividworks',
                'location_name' => 'Owen Ibarra Vividworks',
                'follow_up_on' => '2026-12-21',
                'witness_name' => 'Owen Ibarra Vividworks',
                'minutes_spent' => 25,
                'diary_note' => 'Loyalty Program Food diary 4 · Owen Ibarra Vividworks · Vividworks is a restaurant row for Vividworks in Austin, United States. The amount on this row is 2029.00 USD. It belongs on the Diary · Vividworks book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'loyalty-program-food-open'],
            [
                'title' => 'How Vividworks opens Loyalty Program Food',
                'excerpt' => 'In Austin, Vividworks runs Loyalty Program Food as the daily book of the kitchen, from the first quote to the paid invoice.',
                'body' => 'Vividworks in Austin runs Loyalty Program Food from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'loyalty-program-food-monday'],
            [
                'title' => 'Loyalty Program Food Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Loyalty Program Food, then Money · Vividworks, then Diary · Vividworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
