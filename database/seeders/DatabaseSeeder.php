<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AgencySurveyRecord;
use App\Models\AgencySurveyParty;
use App\Models\AgencySurveyCash;
use App\Models\AgencySurveyCrew;
use App\Models\AgencySurveySupply;
use App\Models\AgencySurveyDiary;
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
                'name' => 'Primefield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4800000667',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@agency-survey.test'],
            [
                'name' => 'Elena Vogel Primefield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+48000006671',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@agency-survey.test'],
            [
                'name' => 'Jonas Novak Primefield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+48000006672',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Primefield',
            'legal_name' => 'Primefield Agency Survey',
            'tagline' => 'Agency Survey in Warsaw',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Poland',
            'city' => 'Warsaw',
            'currency' => 'PLN',
            'address' => '767 Nowy Swiat, Warsaw, Poland',
            'timezone' => 'Europe/Warsaw',
            'locale' => 'pl_PL',
            'company_phone' => '+4800000667',
            'company_email' => 'hello@agency-survey.test',
            'whatsapp' => '4800000667',
            'service_area' => 'Warsaw, Poland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'PRIM-0667',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AgencySurveyRecord::query()->updateOrCreate(
            ['matter_code' => 'Agency Survey record 1 · Elena Vogel Primefield · Primefield'],
            [
                'matter_code' => 'Agency Survey record 1 · Elena Vogel Primefield · Primefield',
                'opened_on' => '2026-12-20',
                'hours_logged' => 3113.00,
                'matter_note' => 'Agency Survey record 1 · Elena Vogel Primefield · Primefield is a professional services row for Primefield in Warsaw, Poland. The amount on this row is 3113.00 PLN. It belongs on the Agency Survey book and is not reused by another application.',
                'tax_amount' => 3113.00,
                'balance_due' => 3113.00
            ]
        );
        AgencySurveyRecord::query()->updateOrCreate(
            ['matter_code' => 'Agency Survey record 2 · Jonas Novak Primefield · Primefield'],
            [
                'matter_code' => 'Agency Survey record 2 · Jonas Novak Primefield · Primefield',
                'opened_on' => '2026-12-21',
                'hours_logged' => 3137.00,
                'matter_note' => 'Agency Survey record 2 · Jonas Novak Primefield · Primefield is a professional services row for Primefield in Warsaw, Poland. The amount on this row is 3137.00 PLN. It belongs on the Agency Survey book and is not reused by another application.',
                'tax_amount' => 3137.00,
                'balance_due' => 3137.00
            ]
        );
        AgencySurveyRecord::query()->updateOrCreate(
            ['matter_code' => 'Agency Survey record 3 · Ines Vogel Primefield · Primefield'],
            [
                'matter_code' => 'Agency Survey record 3 · Ines Vogel Primefield · Primefield',
                'opened_on' => '2026-12-22',
                'hours_logged' => 3161.00,
                'matter_note' => 'Agency Survey record 3 · Ines Vogel Primefield · Primefield is a professional services row for Primefield in Warsaw, Poland. The amount on this row is 3161.00 PLN. It belongs on the Agency Survey book and is not reused by another application.',
                'tax_amount' => 3161.00,
                'balance_due' => 3161.00
            ]
        );
        AgencySurveyRecord::query()->updateOrCreate(
            ['matter_code' => 'Agency Survey record 4 · Hugo Novak Primefield · Primefield'],
            [
                'matter_code' => 'Agency Survey record 4 · Hugo Novak Primefield · Primefield',
                'opened_on' => '2026-12-23',
                'hours_logged' => 3185.00,
                'matter_note' => 'Agency Survey record 4 · Hugo Novak Primefield · Primefield is a professional services row for Primefield in Warsaw, Poland. The amount on this row is 3185.00 PLN. It belongs on the Agency Survey book and is not reused by another application.',
                'tax_amount' => 3185.00,
                'balance_due' => 3185.00
            ]
        );
        AgencySurveyParty::query()->updateOrCreate(
            ['account_name' => 'Agency Survey party 1 · Greta Vogel Primefield · Primefield'],
            [
                'account_name' => 'Agency Survey party 1 · Greta Vogel Primefield · Primefield',
                'contact_name' => 'Greta Vogel Primefield',
                'owner_name' => 'Greta Vogel Primefield',
                'channel_name' => 'Greta Vogel Primefield',
                'quantity_count' => 39,
                'balance_due' => 3124.00
            ]
        );
        AgencySurveyParty::query()->updateOrCreate(
            ['account_name' => 'Agency Survey party 2 · Luca Novak Primefield · Primefield'],
            [
                'account_name' => 'Agency Survey party 2 · Luca Novak Primefield · Primefield',
                'contact_name' => 'Luca Novak Primefield',
                'owner_name' => 'Luca Novak Primefield',
                'channel_name' => 'Luca Novak Primefield',
                'quantity_count' => 44,
                'balance_due' => 3148.00
            ]
        );
        AgencySurveyParty::query()->updateOrCreate(
            ['account_name' => 'Agency Survey party 3 · Freya Vogel Primefield · Primefield'],
            [
                'account_name' => 'Agency Survey party 3 · Freya Vogel Primefield · Primefield',
                'contact_name' => 'Freya Vogel Primefield',
                'owner_name' => 'Freya Vogel Primefield',
                'channel_name' => 'Freya Vogel Primefield',
                'quantity_count' => 49,
                'balance_due' => 3172.00
            ]
        );
        AgencySurveyParty::query()->updateOrCreate(
            ['account_name' => 'Agency Survey party 4 · Mateo Novak Primefield · Primefield'],
            [
                'account_name' => 'Agency Survey party 4 · Mateo Novak Primefield · Primefield',
                'contact_name' => 'Mateo Novak Primefield',
                'owner_name' => 'Mateo Novak Primefield',
                'channel_name' => 'Mateo Novak Primefield',
                'quantity_count' => 54,
                'balance_due' => 3196.00
            ]
        );
        AgencySurveyCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Survey cash 1 · Clara Vogel Primefield · Primefield'],
            [
                'payer_name' => 'Agency Survey cash 1 · Clara Vogel Primefield · Primefield',
                'issued_on' => '2026-12-20',
                'paid_amount' => 3135.00,
                'chase_on' => '2026-12-20',
                'currency_code' => 'Warsaw Currency 1',
                'late_fee' => 3135.00
            ]
        );
        AgencySurveyCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Survey cash 2 · Soren Novak Primefield · Primefield'],
            [
                'payer_name' => 'Agency Survey cash 2 · Soren Novak Primefield · Primefield',
                'issued_on' => '2026-12-21',
                'paid_amount' => 3159.00,
                'chase_on' => '2026-12-21',
                'currency_code' => 'Warsaw Currency 2',
                'late_fee' => 3159.00
            ]
        );
        AgencySurveyCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Survey cash 3 · Petra Vogel Primefield · Primefield'],
            [
                'payer_name' => 'Agency Survey cash 3 · Petra Vogel Primefield · Primefield',
                'issued_on' => '2026-12-22',
                'paid_amount' => 3183.00,
                'chase_on' => '2026-12-22',
                'currency_code' => 'Warsaw Currency 3',
                'late_fee' => 3183.00
            ]
        );
        AgencySurveyCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Survey cash 4 · Nolan Novak Primefield · Primefield'],
            [
                'payer_name' => 'Agency Survey cash 4 · Nolan Novak Primefield · Primefield',
                'issued_on' => '2026-12-23',
                'paid_amount' => 3207.00,
                'chase_on' => '2026-12-23',
                'currency_code' => 'Warsaw Currency 4',
                'late_fee' => 3207.00
            ]
        );
        AgencySurveyCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Survey crew 1 · Elena Vogel Primefield · Primefield'],
            [
                'role_title' => 'Agency Survey crew 1 · Elena Vogel Primefield · Primefield',
                'shift_name' => 'open',
                'review_on' => '2026-12-20',
                'overtime_ok' => true,
                'crew_note' => 'Agency Survey crew 1 · Elena Vogel Primefield · Primefield is a professional services row for Primefield in Warsaw, Poland. The amount on this row is 3146.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.',
                'language_name' => 'Elena Vogel Primefield'
            ]
        );
        AgencySurveyCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Survey crew 2 · Jonas Novak Primefield · Primefield'],
            [
                'role_title' => 'Agency Survey crew 2 · Jonas Novak Primefield · Primefield',
                'shift_name' => 'mid',
                'review_on' => '2026-12-21',
                'overtime_ok' => false,
                'crew_note' => 'Agency Survey crew 2 · Jonas Novak Primefield · Primefield is a professional services row for Primefield in Warsaw, Poland. The amount on this row is 3170.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.',
                'language_name' => 'Jonas Novak Primefield'
            ]
        );
        AgencySurveyCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Survey crew 3 · Ines Vogel Primefield · Primefield'],
            [
                'role_title' => 'Agency Survey crew 3 · Ines Vogel Primefield · Primefield',
                'shift_name' => 'close',
                'review_on' => '2026-12-22',
                'overtime_ok' => true,
                'crew_note' => 'Agency Survey crew 3 · Ines Vogel Primefield · Primefield is a professional services row for Primefield in Warsaw, Poland. The amount on this row is 3194.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.',
                'language_name' => 'Ines Vogel Primefield'
            ]
        );
        AgencySurveyCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Survey crew 4 · Hugo Novak Primefield · Primefield'],
            [
                'role_title' => 'Agency Survey crew 4 · Hugo Novak Primefield · Primefield',
                'shift_name' => 'night',
                'review_on' => '2026-12-23',
                'overtime_ok' => false,
                'crew_note' => 'Agency Survey crew 4 · Hugo Novak Primefield · Primefield is a professional services row for Primefield in Warsaw, Poland. The amount on this row is 3218.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.',
                'language_name' => 'Hugo Novak Primefield'
            ]
        );
        AgencySurveySupply::query()->updateOrCreate(
            ['item_name' => 'Agency Survey supply 1 · Greta Vogel Primefield · Primefield'],
            [
                'item_name' => 'Agency Survey supply 1 · Greta Vogel Primefield · Primefield',
                'pack_qty' => 39,
                'last_cost' => 3157.00,
                'contact_name' => 'Greta Vogel Primefield',
                'quality_ok' => true,
                'warehouse_name' => 'Greta Vogel Primefield'
            ]
        );
        AgencySurveySupply::query()->updateOrCreate(
            ['item_name' => 'Agency Survey supply 2 · Luca Novak Primefield · Primefield'],
            [
                'item_name' => 'Agency Survey supply 2 · Luca Novak Primefield · Primefield',
                'pack_qty' => 44,
                'last_cost' => 3181.00,
                'contact_name' => 'Luca Novak Primefield',
                'quality_ok' => false,
                'warehouse_name' => 'Luca Novak Primefield'
            ]
        );
        AgencySurveySupply::query()->updateOrCreate(
            ['item_name' => 'Agency Survey supply 3 · Freya Vogel Primefield · Primefield'],
            [
                'item_name' => 'Agency Survey supply 3 · Freya Vogel Primefield · Primefield',
                'pack_qty' => 49,
                'last_cost' => 3205.00,
                'contact_name' => 'Freya Vogel Primefield',
                'quality_ok' => true,
                'warehouse_name' => 'Freya Vogel Primefield'
            ]
        );
        AgencySurveySupply::query()->updateOrCreate(
            ['item_name' => 'Agency Survey supply 4 · Mateo Novak Primefield · Primefield'],
            [
                'item_name' => 'Agency Survey supply 4 · Mateo Novak Primefield · Primefield',
                'pack_qty' => 54,
                'last_cost' => 3229.00,
                'contact_name' => 'Mateo Novak Primefield',
                'quality_ok' => false,
                'warehouse_name' => 'Mateo Novak Primefield'
            ]
        );
        AgencySurveyDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Survey diary 1 · Clara Vogel Primefield · Primefield'],
            [
                'owner_name' => 'Agency Survey diary 1 · Clara Vogel Primefield · Primefield',
                'follow_up_on' => '2026-12-20',
                'witness_name' => 'Clara Vogel Primefield',
                'attachment_ref' => 'Warsaw File reference 1',
                'cost_impact' => 3168.00,
                'happened_on' => '2026-12-20'
            ]
        );
        AgencySurveyDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Survey diary 2 · Soren Novak Primefield · Primefield'],
            [
                'owner_name' => 'Agency Survey diary 2 · Soren Novak Primefield · Primefield',
                'follow_up_on' => '2026-12-21',
                'witness_name' => 'Soren Novak Primefield',
                'attachment_ref' => 'Warsaw File reference 2',
                'cost_impact' => 3192.00,
                'happened_on' => '2026-12-21'
            ]
        );
        AgencySurveyDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Survey diary 3 · Petra Vogel Primefield · Primefield'],
            [
                'owner_name' => 'Agency Survey diary 3 · Petra Vogel Primefield · Primefield',
                'follow_up_on' => '2026-12-22',
                'witness_name' => 'Petra Vogel Primefield',
                'attachment_ref' => 'Warsaw File reference 3',
                'cost_impact' => 3216.00,
                'happened_on' => '2026-12-22'
            ]
        );
        AgencySurveyDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Survey diary 4 · Nolan Novak Primefield · Primefield'],
            [
                'owner_name' => 'Agency Survey diary 4 · Nolan Novak Primefield · Primefield',
                'follow_up_on' => '2026-12-23',
                'witness_name' => 'Nolan Novak Primefield',
                'attachment_ref' => 'Warsaw File reference 4',
                'cost_impact' => 3240.00,
                'happened_on' => '2026-12-23'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'agency-survey-open'],
            [
                'title' => 'How Primefield opens Agency Survey',
                'excerpt' => 'Primefield keeps Agency Survey on one screen so a professional services team in Warsaw can see jobs, stock, and cash together.',
                'body' => 'Primefield in Warsaw runs Agency Survey from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'agency-survey-monday'],
            [
                'title' => 'Agency Survey Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Agency Survey, then Money · Primefield, then Diary · Primefield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
