<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PaymentTrackerSalonRecord;
use App\Models\PaymentTrackerSalonParty;
use App\Models\PaymentTrackerSalonCash;
use App\Models\PaymentTrackerSalonCrew;
use App\Models\PaymentTrackerSalonSupply;
use App\Models\PaymentTrackerSalonDiary;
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
                'name' => 'Nimbusfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6400000690',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@payment-tracker-salon.test'],
            [
                'name' => 'Elena Horvat Nimbusfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+64000006901',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@payment-tracker-salon.test'],
            [
                'name' => 'Jonas Silva Nimbusfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+64000006902',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Nimbusfield',
            'legal_name' => 'Nimbusfield Payment Tracker Salon',
            'tagline' => 'Payment Tracker Salon in Auckland',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'New Zealand',
            'city' => 'Auckland',
            'currency' => 'NZD',
            'address' => '790 Queen Street, Auckland, New Zealand',
            'timezone' => 'Pacific/Auckland',
            'locale' => 'en_NZ',
            'company_phone' => '+6400000690',
            'company_email' => 'hello@payment-tracker-salon.test',
            'whatsapp' => '6400000690',
            'service_area' => 'Auckland, New Zealand',
            'tax_name' => 'GST',
            'tax_rate' => '15',
            'invoice_prefix' => 'NIMB-0690',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PaymentTrackerSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Payment Tracker Salon record 1 · Elena Horvat Nimbusfield · Nimbusfield'],
            [
                'service_name' => 'Payment Tracker Salon record 1 · Elena Horvat Nimbusfield · Nimbusfield',
                'stylist_name' => 'Elena Horvat Nimbusfield',
                'retail_added' => true,
                'reference_code' => 'Auckland Reference 1',
                'tax_amount' => 3550.00,
                'source_name' => 'Elena Horvat Nimbusfield'
            ]
        );
        PaymentTrackerSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Payment Tracker Salon record 2 · Jonas Silva Nimbusfield · Nimbusfield'],
            [
                'service_name' => 'Payment Tracker Salon record 2 · Jonas Silva Nimbusfield · Nimbusfield',
                'stylist_name' => 'Jonas Silva Nimbusfield',
                'retail_added' => false,
                'reference_code' => 'Auckland Reference 2',
                'tax_amount' => 3574.00,
                'source_name' => 'Jonas Silva Nimbusfield'
            ]
        );
        PaymentTrackerSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Payment Tracker Salon record 3 · Ines Horvat Nimbusfield · Nimbusfield'],
            [
                'service_name' => 'Payment Tracker Salon record 3 · Ines Horvat Nimbusfield · Nimbusfield',
                'stylist_name' => 'Ines Horvat Nimbusfield',
                'retail_added' => true,
                'reference_code' => 'Auckland Reference 3',
                'tax_amount' => 3598.00,
                'source_name' => 'Ines Horvat Nimbusfield'
            ]
        );
        PaymentTrackerSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Payment Tracker Salon record 4 · Hugo Silva Nimbusfield · Nimbusfield'],
            [
                'service_name' => 'Payment Tracker Salon record 4 · Hugo Silva Nimbusfield · Nimbusfield',
                'stylist_name' => 'Hugo Silva Nimbusfield',
                'retail_added' => false,
                'reference_code' => 'Auckland Reference 4',
                'tax_amount' => 3622.00,
                'source_name' => 'Hugo Silva Nimbusfield'
            ]
        );
        PaymentTrackerSalonParty::query()->updateOrCreate(
            ['account_name' => 'Payment Tracker Salon party 1 · Greta Horvat Nimbusfield · Nimbusfield'],
            [
                'account_name' => 'Payment Tracker Salon party 1 · Greta Horvat Nimbusfield · Nimbusfield',
                'contact_name' => 'Greta Horvat Nimbusfield',
                'owner_name' => 'Greta Horvat Nimbusfield',
                'tax_amount' => 3561.00,
                'approved_flag' => true,
                'sequence_no' => 62
            ]
        );
        PaymentTrackerSalonParty::query()->updateOrCreate(
            ['account_name' => 'Payment Tracker Salon party 2 · Luca Silva Nimbusfield · Nimbusfield'],
            [
                'account_name' => 'Payment Tracker Salon party 2 · Luca Silva Nimbusfield · Nimbusfield',
                'contact_name' => 'Luca Silva Nimbusfield',
                'owner_name' => 'Luca Silva Nimbusfield',
                'tax_amount' => 3585.00,
                'approved_flag' => false,
                'sequence_no' => 67
            ]
        );
        PaymentTrackerSalonParty::query()->updateOrCreate(
            ['account_name' => 'Payment Tracker Salon party 3 · Freya Horvat Nimbusfield · Nimbusfield'],
            [
                'account_name' => 'Payment Tracker Salon party 3 · Freya Horvat Nimbusfield · Nimbusfield',
                'contact_name' => 'Freya Horvat Nimbusfield',
                'owner_name' => 'Freya Horvat Nimbusfield',
                'tax_amount' => 3609.00,
                'approved_flag' => true,
                'sequence_no' => 72
            ]
        );
        PaymentTrackerSalonParty::query()->updateOrCreate(
            ['account_name' => 'Payment Tracker Salon party 4 · Mateo Silva Nimbusfield · Nimbusfield'],
            [
                'account_name' => 'Payment Tracker Salon party 4 · Mateo Silva Nimbusfield · Nimbusfield',
                'contact_name' => 'Mateo Silva Nimbusfield',
                'owner_name' => 'Mateo Silva Nimbusfield',
                'tax_amount' => 3633.00,
                'approved_flag' => false,
                'sequence_no' => 77
            ]
        );
        PaymentTrackerSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Payment Tracker Salon cash 1 · Clara Horvat Nimbusfield · Nimbusfield'],
            [
                'payer_name' => 'Payment Tracker Salon cash 1 · Clara Horvat Nimbusfield · Nimbusfield',
                'due_on' => '2026-12-16',
                'tax_amount' => 3572.00,
                'money_state' => 'draft',
                'approved_flag' => true,
                'money_note' => 'Payment Tracker Salon cash 1 · Clara Horvat Nimbusfield · Nimbusfield is a salon and wellness row for Nimbusfield in Auckland, New Zealand. The amount on this row is 3572.00 NZD. It belongs on the Money · Nimbusfield book and is not reused by another application.'
            ]
        );
        PaymentTrackerSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Payment Tracker Salon cash 2 · Soren Silva Nimbusfield · Nimbusfield'],
            [
                'payer_name' => 'Payment Tracker Salon cash 2 · Soren Silva Nimbusfield · Nimbusfield',
                'due_on' => '2026-12-17',
                'tax_amount' => 3596.00,
                'money_state' => 'sent',
                'approved_flag' => false,
                'money_note' => 'Payment Tracker Salon cash 2 · Soren Silva Nimbusfield · Nimbusfield is a salon and wellness row for Nimbusfield in Auckland, New Zealand. The amount on this row is 3596.00 NZD. It belongs on the Money · Nimbusfield book and is not reused by another application.'
            ]
        );
        PaymentTrackerSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Payment Tracker Salon cash 3 · Petra Horvat Nimbusfield · Nimbusfield'],
            [
                'payer_name' => 'Payment Tracker Salon cash 3 · Petra Horvat Nimbusfield · Nimbusfield',
                'due_on' => '2026-12-18',
                'tax_amount' => 3620.00,
                'money_state' => 'partial',
                'approved_flag' => true,
                'money_note' => 'Payment Tracker Salon cash 3 · Petra Horvat Nimbusfield · Nimbusfield is a salon and wellness row for Nimbusfield in Auckland, New Zealand. The amount on this row is 3620.00 NZD. It belongs on the Money · Nimbusfield book and is not reused by another application.'
            ]
        );
        PaymentTrackerSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Payment Tracker Salon cash 4 · Nolan Silva Nimbusfield · Nimbusfield'],
            [
                'payer_name' => 'Payment Tracker Salon cash 4 · Nolan Silva Nimbusfield · Nimbusfield',
                'due_on' => '2026-12-19',
                'tax_amount' => 3644.00,
                'money_state' => 'paid',
                'approved_flag' => false,
                'money_note' => 'Payment Tracker Salon cash 4 · Nolan Silva Nimbusfield · Nimbusfield is a salon and wellness row for Nimbusfield in Auckland, New Zealand. The amount on this row is 3644.00 NZD. It belongs on the Money · Nimbusfield book and is not reused by another application.'
            ]
        );
        PaymentTrackerSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Payment Tracker Salon crew 1 · Elena Horvat Nimbusfield · Nimbusfield'],
            [
                'role_title' => 'Payment Tracker Salon crew 1 · Elena Horvat Nimbusfield · Nimbusfield',
                'hourly_rate' => 3583.00,
                'active_crew' => true,
                'station_name' => 'Elena Horvat Nimbusfield',
                'overtime_ok' => true,
                'badge_code' => 'Auckland Badge 1'
            ]
        );
        PaymentTrackerSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Payment Tracker Salon crew 2 · Jonas Silva Nimbusfield · Nimbusfield'],
            [
                'role_title' => 'Payment Tracker Salon crew 2 · Jonas Silva Nimbusfield · Nimbusfield',
                'hourly_rate' => 3607.00,
                'active_crew' => false,
                'station_name' => 'Jonas Silva Nimbusfield',
                'overtime_ok' => false,
                'badge_code' => 'Auckland Badge 2'
            ]
        );
        PaymentTrackerSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Payment Tracker Salon crew 3 · Ines Horvat Nimbusfield · Nimbusfield'],
            [
                'role_title' => 'Payment Tracker Salon crew 3 · Ines Horvat Nimbusfield · Nimbusfield',
                'hourly_rate' => 3631.00,
                'active_crew' => true,
                'station_name' => 'Ines Horvat Nimbusfield',
                'overtime_ok' => true,
                'badge_code' => 'Auckland Badge 3'
            ]
        );
        PaymentTrackerSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Payment Tracker Salon crew 4 · Hugo Silva Nimbusfield · Nimbusfield'],
            [
                'role_title' => 'Payment Tracker Salon crew 4 · Hugo Silva Nimbusfield · Nimbusfield',
                'hourly_rate' => 3655.00,
                'active_crew' => false,
                'station_name' => 'Hugo Silva Nimbusfield',
                'overtime_ok' => false,
                'badge_code' => 'Auckland Badge 4'
            ]
        );
        PaymentTrackerSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Payment Tracker Salon supply 1 · Greta Horvat Nimbusfield · Nimbusfield'],
            [
                'item_name' => 'Payment Tracker Salon supply 1 · Greta Horvat Nimbusfield · Nimbusfield',
                'last_cost' => 3594.00,
                'lead_days' => 62,
                'next_delivery' => '2026-12-16',
                'min_order' => 62,
                'quality_ok' => true
            ]
        );
        PaymentTrackerSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Payment Tracker Salon supply 2 · Luca Silva Nimbusfield · Nimbusfield'],
            [
                'item_name' => 'Payment Tracker Salon supply 2 · Luca Silva Nimbusfield · Nimbusfield',
                'last_cost' => 3618.00,
                'lead_days' => 67,
                'next_delivery' => '2026-12-17',
                'min_order' => 67,
                'quality_ok' => false
            ]
        );
        PaymentTrackerSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Payment Tracker Salon supply 3 · Freya Horvat Nimbusfield · Nimbusfield'],
            [
                'item_name' => 'Payment Tracker Salon supply 3 · Freya Horvat Nimbusfield · Nimbusfield',
                'last_cost' => 3642.00,
                'lead_days' => 72,
                'next_delivery' => '2026-12-18',
                'min_order' => 72,
                'quality_ok' => true
            ]
        );
        PaymentTrackerSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Payment Tracker Salon supply 4 · Mateo Silva Nimbusfield · Nimbusfield'],
            [
                'item_name' => 'Payment Tracker Salon supply 4 · Mateo Silva Nimbusfield · Nimbusfield',
                'last_cost' => 3666.00,
                'lead_days' => 77,
                'next_delivery' => '2026-12-19',
                'min_order' => 77,
                'quality_ok' => false
            ]
        );
        PaymentTrackerSalonDiary::query()->updateOrCreate(
            ['location_name' => 'Payment Tracker Salon diary 1 · Clara Horvat Nimbusfield · Nimbusfield'],
            [
                'location_name' => 'Payment Tracker Salon diary 1 · Clara Horvat Nimbusfield · Nimbusfield',
                'closed_flag' => true,
                'entry_body' => 'Payment Tracker Salon diary 1 · Clara Horvat Nimbusfield · Nimbusfield is a salon and wellness row for Nimbusfield in Auckland, New Zealand. The amount on this row is 3605.00 NZD. It belongs on the Diary · Nimbusfield book and is not reused by another application.',
                'next_step' => 'Auckland Next step 1',
                'diary_note' => 'Payment Tracker Salon diary 1 · Clara Horvat Nimbusfield · Nimbusfield is a salon and wellness row for Nimbusfield in Auckland, New Zealand. The amount on this row is 3605.00 NZD. It belongs on the Diary · Nimbusfield book and is not reused by another application.',
                'happened_on' => '2026-12-16'
            ]
        );
        PaymentTrackerSalonDiary::query()->updateOrCreate(
            ['location_name' => 'Payment Tracker Salon diary 2 · Soren Silva Nimbusfield · Nimbusfield'],
            [
                'location_name' => 'Payment Tracker Salon diary 2 · Soren Silva Nimbusfield · Nimbusfield',
                'closed_flag' => false,
                'entry_body' => 'Payment Tracker Salon diary 2 · Soren Silva Nimbusfield · Nimbusfield is a salon and wellness row for Nimbusfield in Auckland, New Zealand. The amount on this row is 3629.00 NZD. It belongs on the Diary · Nimbusfield book and is not reused by another application.',
                'next_step' => 'Auckland Next step 2',
                'diary_note' => 'Payment Tracker Salon diary 2 · Soren Silva Nimbusfield · Nimbusfield is a salon and wellness row for Nimbusfield in Auckland, New Zealand. The amount on this row is 3629.00 NZD. It belongs on the Diary · Nimbusfield book and is not reused by another application.',
                'happened_on' => '2026-12-17'
            ]
        );
        PaymentTrackerSalonDiary::query()->updateOrCreate(
            ['location_name' => 'Payment Tracker Salon diary 3 · Petra Horvat Nimbusfield · Nimbusfield'],
            [
                'location_name' => 'Payment Tracker Salon diary 3 · Petra Horvat Nimbusfield · Nimbusfield',
                'closed_flag' => true,
                'entry_body' => 'Payment Tracker Salon diary 3 · Petra Horvat Nimbusfield · Nimbusfield is a salon and wellness row for Nimbusfield in Auckland, New Zealand. The amount on this row is 3653.00 NZD. It belongs on the Diary · Nimbusfield book and is not reused by another application.',
                'next_step' => 'Auckland Next step 3',
                'diary_note' => 'Payment Tracker Salon diary 3 · Petra Horvat Nimbusfield · Nimbusfield is a salon and wellness row for Nimbusfield in Auckland, New Zealand. The amount on this row is 3653.00 NZD. It belongs on the Diary · Nimbusfield book and is not reused by another application.',
                'happened_on' => '2026-12-18'
            ]
        );
        PaymentTrackerSalonDiary::query()->updateOrCreate(
            ['location_name' => 'Payment Tracker Salon diary 4 · Nolan Silva Nimbusfield · Nimbusfield'],
            [
                'location_name' => 'Payment Tracker Salon diary 4 · Nolan Silva Nimbusfield · Nimbusfield',
                'closed_flag' => false,
                'entry_body' => 'Payment Tracker Salon diary 4 · Nolan Silva Nimbusfield · Nimbusfield is a salon and wellness row for Nimbusfield in Auckland, New Zealand. The amount on this row is 3677.00 NZD. It belongs on the Diary · Nimbusfield book and is not reused by another application.',
                'next_step' => 'Auckland Next step 4',
                'diary_note' => 'Payment Tracker Salon diary 4 · Nolan Silva Nimbusfield · Nimbusfield is a salon and wellness row for Nimbusfield in Auckland, New Zealand. The amount on this row is 3677.00 NZD. It belongs on the Diary · Nimbusfield book and is not reused by another application.',
                'happened_on' => '2026-12-19'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'payment-tracker-salon-open'],
            [
                'title' => 'How Nimbusfield opens Payment Tracker Salon',
                'excerpt' => 'In Auckland, Nimbusfield runs Payment Tracker Salon as the daily book of the salon, from the first quote to the paid invoice.',
                'body' => 'Nimbusfield in Auckland runs Payment Tracker Salon from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'payment-tracker-salon-monday'],
            [
                'title' => 'Payment Tracker Salon Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open Payment Tracker Salon, then Money · Nimbusfield, then Diary · Nimbusfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
