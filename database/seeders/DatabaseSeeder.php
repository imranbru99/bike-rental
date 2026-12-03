<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BikeRentalRecord;
use App\Models\BikeRentalParty;
use App\Models\BikeRentalCash;
use App\Models\BikeRentalCrew;
use App\Models\BikeRentalSupply;
use App\Models\BikeRentalDiary;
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
                'name' => 'Crownhall Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9400000879',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@bike-rental.test'],
            [
                'name' => 'Amina Begum Crownhall',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+94000008791',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@bike-rental.test'],
            [
                'name' => 'Yusuf Islam Crownhall',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+94000008792',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Crownhall',
            'legal_name' => 'Crownhall Bike Rental',
            'tagline' => 'Bike Rental in Colombo',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Sri Lanka',
            'city' => 'Colombo',
            'currency' => 'LKR',
            'address' => '979 Galle Road, Colombo, Sri Lanka',
            'timezone' => 'Asia/Colombo',
            'locale' => 'en_LK',
            'company_phone' => '+9400000879',
            'company_email' => 'hello@bike-rental.test',
            'whatsapp' => '9400000879',
            'service_area' => 'Colombo, Sri Lanka',
            'tax_name' => 'VAT',
            'tax_rate' => '18',
            'invoice_prefix' => 'CROW-0879',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BikeRentalRecord::query()->updateOrCreate(
            ['job_title' => 'Bike Rental record 1 · Amina Begum Crownhall · Crownhall'],
            [
                'job_title' => 'Bike Rental record 1 · Amina Begum Crownhall · Crownhall',
                'booked_for' => '2026-12-16 08:15:00',
                'charge_amt' => 2341.00,
                'desk_note' => 'Bike Rental record 1 · Amina Begum Crownhall · Crownhall is a local business row for Crownhall in Colombo, Sri Lanka. The amount on this row is 2341.00 LKR. It belongs on the Bike Rental book and is not reused by another application.',
                'money_amount' => 2341.00,
                'handler_name' => 'Amina Begum Crownhall'
            ]
        );
        BikeRentalRecord::query()->updateOrCreate(
            ['job_title' => 'Bike Rental record 2 · Yusuf Islam Crownhall · Crownhall'],
            [
                'job_title' => 'Bike Rental record 2 · Yusuf Islam Crownhall · Crownhall',
                'booked_for' => '2026-12-17 09:15:00',
                'charge_amt' => 2365.00,
                'desk_note' => 'Bike Rental record 2 · Yusuf Islam Crownhall · Crownhall is a local business row for Crownhall in Colombo, Sri Lanka. The amount on this row is 2365.00 LKR. It belongs on the Bike Rental book and is not reused by another application.',
                'money_amount' => 2365.00,
                'handler_name' => 'Yusuf Islam Crownhall'
            ]
        );
        BikeRentalRecord::query()->updateOrCreate(
            ['job_title' => 'Bike Rental record 3 · Noor Begum Crownhall · Crownhall'],
            [
                'job_title' => 'Bike Rental record 3 · Noor Begum Crownhall · Crownhall',
                'booked_for' => '2026-12-18 10:15:00',
                'charge_amt' => 2389.00,
                'desk_note' => 'Bike Rental record 3 · Noor Begum Crownhall · Crownhall is a local business row for Crownhall in Colombo, Sri Lanka. The amount on this row is 2389.00 LKR. It belongs on the Bike Rental book and is not reused by another application.',
                'money_amount' => 2389.00,
                'handler_name' => 'Noor Begum Crownhall'
            ]
        );
        BikeRentalRecord::query()->updateOrCreate(
            ['job_title' => 'Bike Rental record 4 · Farid Islam Crownhall · Crownhall'],
            [
                'job_title' => 'Bike Rental record 4 · Farid Islam Crownhall · Crownhall',
                'booked_for' => '2026-12-19 11:15:00',
                'charge_amt' => 2413.00,
                'desk_note' => 'Bike Rental record 4 · Farid Islam Crownhall · Crownhall is a local business row for Crownhall in Colombo, Sri Lanka. The amount on this row is 2413.00 LKR. It belongs on the Bike Rental book and is not reused by another application.',
                'money_amount' => 2413.00,
                'handler_name' => 'Farid Islam Crownhall'
            ]
        );
        BikeRentalParty::query()->updateOrCreate(
            ['account_name' => 'Bike Rental party 1 · Hana Begum Crownhall · Crownhall'],
            [
                'account_name' => 'Bike Rental party 1 · Hana Begum Crownhall · Crownhall',
                'phone_no' => 'Colombo Phone 1',
                'city_name' => 'Hana Begum Crownhall',
                'open_balance' => 2352.00,
                'opened_on' => '2026-12-16',
                'window_start' => '2026-12-16 08:15:00'
            ]
        );
        BikeRentalParty::query()->updateOrCreate(
            ['account_name' => 'Bike Rental party 2 · Imran Islam Crownhall · Crownhall'],
            [
                'account_name' => 'Bike Rental party 2 · Imran Islam Crownhall · Crownhall',
                'phone_no' => 'Colombo Phone 2',
                'city_name' => 'Imran Islam Crownhall',
                'open_balance' => 2376.00,
                'opened_on' => '2026-12-17',
                'window_start' => '2026-12-17 09:15:00'
            ]
        );
        BikeRentalParty::query()->updateOrCreate(
            ['account_name' => 'Bike Rental party 3 · Sadia Begum Crownhall · Crownhall'],
            [
                'account_name' => 'Bike Rental party 3 · Sadia Begum Crownhall · Crownhall',
                'phone_no' => 'Colombo Phone 3',
                'city_name' => 'Sadia Begum Crownhall',
                'open_balance' => 2400.00,
                'opened_on' => '2026-12-18',
                'window_start' => '2026-12-18 10:15:00'
            ]
        );
        BikeRentalParty::query()->updateOrCreate(
            ['account_name' => 'Bike Rental party 4 · Rahim Islam Crownhall · Crownhall'],
            [
                'account_name' => 'Bike Rental party 4 · Rahim Islam Crownhall · Crownhall',
                'phone_no' => 'Colombo Phone 4',
                'city_name' => 'Rahim Islam Crownhall',
                'open_balance' => 2424.00,
                'opened_on' => '2026-12-19',
                'window_start' => '2026-12-19 11:15:00'
            ]
        );
        BikeRentalCash::query()->updateOrCreate(
            ['reference_code' => 'Bike Rental cash 1 · Lamia Begum Crownhall · Crownhall'],
            [
                'reference_code' => 'Bike Rental cash 1 · Lamia Begum Crownhall · Crownhall',
                'receipt_sent' => true,
                'currency_code' => 'Colombo Currency 1',
                'net_amount' => 2363.00,
                'tax_amount' => 2363.00,
                'method_name' => 'cash'
            ]
        );
        BikeRentalCash::query()->updateOrCreate(
            ['reference_code' => 'Bike Rental cash 2 · Kabir Islam Crownhall · Crownhall'],
            [
                'reference_code' => 'Bike Rental cash 2 · Kabir Islam Crownhall · Crownhall',
                'receipt_sent' => false,
                'currency_code' => 'Colombo Currency 2',
                'net_amount' => 2387.00,
                'tax_amount' => 2387.00,
                'method_name' => 'card'
            ]
        );
        BikeRentalCash::query()->updateOrCreate(
            ['reference_code' => 'Bike Rental cash 3 · Nusrat Begum Crownhall · Crownhall'],
            [
                'reference_code' => 'Bike Rental cash 3 · Nusrat Begum Crownhall · Crownhall',
                'receipt_sent' => true,
                'currency_code' => 'Colombo Currency 3',
                'net_amount' => 2411.00,
                'tax_amount' => 2411.00,
                'method_name' => 'transfer'
            ]
        );
        BikeRentalCash::query()->updateOrCreate(
            ['reference_code' => 'Bike Rental cash 4 · Tariq Islam Crownhall · Crownhall'],
            [
                'reference_code' => 'Bike Rental cash 4 · Tariq Islam Crownhall · Crownhall',
                'receipt_sent' => false,
                'currency_code' => 'Colombo Currency 4',
                'net_amount' => 2435.00,
                'tax_amount' => 2435.00,
                'method_name' => 'credit'
            ]
        );
        BikeRentalCrew::query()->updateOrCreate(
            ['phone_no' => 'Bike Rental crew 1 · Amina Begum Crownhall · Crownhall'],
            [
                'phone_no' => 'Bike Rental crew 1 · Amina Begum Crownhall · Crownhall',
                'hours_week' => 71,
                'active_crew' => true,
                'station_name' => 'Amina Begum Crownhall',
                'badge_code' => 'Colombo Badge 1',
                'language_name' => 'Amina Begum Crownhall'
            ]
        );
        BikeRentalCrew::query()->updateOrCreate(
            ['phone_no' => 'Bike Rental crew 2 · Yusuf Islam Crownhall · Crownhall'],
            [
                'phone_no' => 'Bike Rental crew 2 · Yusuf Islam Crownhall · Crownhall',
                'hours_week' => 76,
                'active_crew' => false,
                'station_name' => 'Yusuf Islam Crownhall',
                'badge_code' => 'Colombo Badge 2',
                'language_name' => 'Yusuf Islam Crownhall'
            ]
        );
        BikeRentalCrew::query()->updateOrCreate(
            ['phone_no' => 'Bike Rental crew 3 · Noor Begum Crownhall · Crownhall'],
            [
                'phone_no' => 'Bike Rental crew 3 · Noor Begum Crownhall · Crownhall',
                'hours_week' => 81,
                'active_crew' => true,
                'station_name' => 'Noor Begum Crownhall',
                'badge_code' => 'Colombo Badge 3',
                'language_name' => 'Noor Begum Crownhall'
            ]
        );
        BikeRentalCrew::query()->updateOrCreate(
            ['phone_no' => 'Bike Rental crew 4 · Farid Islam Crownhall · Crownhall'],
            [
                'phone_no' => 'Bike Rental crew 4 · Farid Islam Crownhall · Crownhall',
                'hours_week' => 86,
                'active_crew' => false,
                'station_name' => 'Farid Islam Crownhall',
                'badge_code' => 'Colombo Badge 4',
                'language_name' => 'Farid Islam Crownhall'
            ]
        );
        BikeRentalSupply::query()->updateOrCreate(
            ['contact_name' => 'Bike Rental supply 1 · Hana Begum Crownhall · Crownhall'],
            [
                'contact_name' => 'Bike Rental supply 1 · Hana Begum Crownhall · Crownhall',
                'contract_until' => '2026-12-16',
                'supply_note' => 'Bike Rental supply 1 · Hana Begum Crownhall · Crownhall is a local business row for Crownhall in Colombo, Sri Lanka. The amount on this row is 2385.00 LKR. It belongs on the Suppliers · Bike Rental book and is not reused by another application.',
                'tax_number' => 'Colombo Tax number 1',
                'last_cost' => 2385.00,
                'preferred' => true
            ]
        );
        BikeRentalSupply::query()->updateOrCreate(
            ['contact_name' => 'Bike Rental supply 2 · Imran Islam Crownhall · Crownhall'],
            [
                'contact_name' => 'Bike Rental supply 2 · Imran Islam Crownhall · Crownhall',
                'contract_until' => '2026-12-17',
                'supply_note' => 'Bike Rental supply 2 · Imran Islam Crownhall · Crownhall is a local business row for Crownhall in Colombo, Sri Lanka. The amount on this row is 2409.00 LKR. It belongs on the Suppliers · Bike Rental book and is not reused by another application.',
                'tax_number' => 'Colombo Tax number 2',
                'last_cost' => 2409.00,
                'preferred' => false
            ]
        );
        BikeRentalSupply::query()->updateOrCreate(
            ['contact_name' => 'Bike Rental supply 3 · Sadia Begum Crownhall · Crownhall'],
            [
                'contact_name' => 'Bike Rental supply 3 · Sadia Begum Crownhall · Crownhall',
                'contract_until' => '2026-12-18',
                'supply_note' => 'Bike Rental supply 3 · Sadia Begum Crownhall · Crownhall is a local business row for Crownhall in Colombo, Sri Lanka. The amount on this row is 2433.00 LKR. It belongs on the Suppliers · Bike Rental book and is not reused by another application.',
                'tax_number' => 'Colombo Tax number 3',
                'last_cost' => 2433.00,
                'preferred' => true
            ]
        );
        BikeRentalSupply::query()->updateOrCreate(
            ['contact_name' => 'Bike Rental supply 4 · Rahim Islam Crownhall · Crownhall'],
            [
                'contact_name' => 'Bike Rental supply 4 · Rahim Islam Crownhall · Crownhall',
                'contract_until' => '2026-12-19',
                'supply_note' => 'Bike Rental supply 4 · Rahim Islam Crownhall · Crownhall is a local business row for Crownhall in Colombo, Sri Lanka. The amount on this row is 2457.00 LKR. It belongs on the Suppliers · Bike Rental book and is not reused by another application.',
                'tax_number' => 'Colombo Tax number 4',
                'last_cost' => 2457.00,
                'preferred' => false
            ]
        );
        BikeRentalDiary::query()->updateOrCreate(
            ['witness_name' => 'Bike Rental diary 1 · Lamia Begum Crownhall · Crownhall'],
            [
                'witness_name' => 'Bike Rental diary 1 · Lamia Begum Crownhall · Crownhall',
                'minutes_spent' => 71,
                'public_flag' => true,
                'follow_up_on' => '2026-12-16',
                'closed_flag' => true,
                'entry_body' => 'Bike Rental diary 1 · Lamia Begum Crownhall · Crownhall is a local business row for Crownhall in Colombo, Sri Lanka. The amount on this row is 2396.00 LKR. It belongs on the Diary · Crownhall book and is not reused by another application.'
            ]
        );
        BikeRentalDiary::query()->updateOrCreate(
            ['witness_name' => 'Bike Rental diary 2 · Kabir Islam Crownhall · Crownhall'],
            [
                'witness_name' => 'Bike Rental diary 2 · Kabir Islam Crownhall · Crownhall',
                'minutes_spent' => 76,
                'public_flag' => false,
                'follow_up_on' => '2026-12-17',
                'closed_flag' => false,
                'entry_body' => 'Bike Rental diary 2 · Kabir Islam Crownhall · Crownhall is a local business row for Crownhall in Colombo, Sri Lanka. The amount on this row is 2420.00 LKR. It belongs on the Diary · Crownhall book and is not reused by another application.'
            ]
        );
        BikeRentalDiary::query()->updateOrCreate(
            ['witness_name' => 'Bike Rental diary 3 · Nusrat Begum Crownhall · Crownhall'],
            [
                'witness_name' => 'Bike Rental diary 3 · Nusrat Begum Crownhall · Crownhall',
                'minutes_spent' => 81,
                'public_flag' => true,
                'follow_up_on' => '2026-12-18',
                'closed_flag' => true,
                'entry_body' => 'Bike Rental diary 3 · Nusrat Begum Crownhall · Crownhall is a local business row for Crownhall in Colombo, Sri Lanka. The amount on this row is 2444.00 LKR. It belongs on the Diary · Crownhall book and is not reused by another application.'
            ]
        );
        BikeRentalDiary::query()->updateOrCreate(
            ['witness_name' => 'Bike Rental diary 4 · Tariq Islam Crownhall · Crownhall'],
            [
                'witness_name' => 'Bike Rental diary 4 · Tariq Islam Crownhall · Crownhall',
                'minutes_spent' => 86,
                'public_flag' => false,
                'follow_up_on' => '2026-12-19',
                'closed_flag' => false,
                'entry_body' => 'Bike Rental diary 4 · Tariq Islam Crownhall · Crownhall is a local business row for Crownhall in Colombo, Sri Lanka. The amount on this row is 2468.00 LKR. It belongs on the Diary · Crownhall book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'bike-rental-open'],
            [
                'title' => 'How Crownhall opens Bike Rental',
                'excerpt' => 'Crownhall\'s Bike Rental is the local business record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Crownhall in Colombo runs Bike Rental from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'bike-rental-monday'],
            [
                'title' => 'Bike Rental Monday checklist',
                'category' => 'local business',
                'body' => 'Open Bike Rental, then Money · Crownhall, then Diary · Crownhall. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
