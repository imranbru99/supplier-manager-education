<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SupplierManagerEducationRecord;
use App\Models\SupplierManagerEducationParty;
use App\Models\SupplierManagerEducationCash;
use App\Models\SupplierManagerEducationCrew;
use App\Models\SupplierManagerEducationSupply;
use App\Models\SupplierManagerEducationDiary;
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
                'name' => 'Quietroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8400000365',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@supplier-manager-education.test'],
            [
                'name' => 'Hana Tan Quietroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+84000003651',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@supplier-manager-education.test'],
            [
                'name' => 'Kenji Pham Quietroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+84000003652',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quietroom',
            'legal_name' => 'Quietroom Supplier Manager Education',
            'tagline' => 'Supplier Manager Education in Hanoi',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Vietnam',
            'city' => 'Hanoi',
            'currency' => 'VND',
            'address' => '465 Pho Hue, Hanoi, Vietnam',
            'timezone' => 'Asia/Ho_Chi_Minh',
            'locale' => 'vi_VN',
            'company_phone' => '+8400000365',
            'company_email' => 'hello@supplier-manager-education.test',
            'whatsapp' => '8400000365',
            'service_area' => 'Hanoi, Vietnam',
            'tax_name' => 'VAT',
            'tax_rate' => '10',
            'invoice_prefix' => 'QUIE-0365',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SupplierManagerEducationRecord::query()->updateOrCreate(
            ['student_code' => 'Supplier Manager Education record 1 · Hana Tan Quietroom · Quietroom'],
            [
                'student_code' => 'Supplier Manager Education record 1 · Hana Tan Quietroom · Quietroom',
                'course_name' => 'Hana Tan Quietroom',
                'session_on' => '2026-12-15',
                'present_flag' => true,
                'priority_band' => 'low',
                'money_amount' => 2175.00
            ]
        );
        SupplierManagerEducationRecord::query()->updateOrCreate(
            ['student_code' => 'Supplier Manager Education record 2 · Kenji Pham Quietroom · Quietroom'],
            [
                'student_code' => 'Supplier Manager Education record 2 · Kenji Pham Quietroom · Quietroom',
                'course_name' => 'Kenji Pham Quietroom',
                'session_on' => '2026-12-16',
                'present_flag' => false,
                'priority_band' => 'normal',
                'money_amount' => 2199.00
            ]
        );
        SupplierManagerEducationRecord::query()->updateOrCreate(
            ['student_code' => 'Supplier Manager Education record 3 · Mei Tan Quietroom · Quietroom'],
            [
                'student_code' => 'Supplier Manager Education record 3 · Mei Tan Quietroom · Quietroom',
                'course_name' => 'Mei Tan Quietroom',
                'session_on' => '2026-12-17',
                'present_flag' => true,
                'priority_band' => 'high',
                'money_amount' => 2223.00
            ]
        );
        SupplierManagerEducationRecord::query()->updateOrCreate(
            ['student_code' => 'Supplier Manager Education record 4 · Sora Pham Quietroom · Quietroom'],
            [
                'student_code' => 'Supplier Manager Education record 4 · Sora Pham Quietroom · Quietroom',
                'course_name' => 'Sora Pham Quietroom',
                'session_on' => '2026-12-18',
                'present_flag' => false,
                'priority_band' => 'urgent',
                'money_amount' => 2247.00
            ]
        );
        SupplierManagerEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Supplier Manager Education party 1 · Minh Tan Quietroom · Quietroom'],
            [
                'learner_name' => 'Supplier Manager Education party 1 · Minh Tan Quietroom · Quietroom',
                'guardian_name' => 'Minh Tan Quietroom',
                'attendance_pct' => 7,
                'enrolled_on' => '2026-12-15',
                'window_start' => '2026-12-15 08:15:00',
                'sequence_no' => 7
            ]
        );
        SupplierManagerEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Supplier Manager Education party 2 · Aya Pham Quietroom · Quietroom'],
            [
                'learner_name' => 'Supplier Manager Education party 2 · Aya Pham Quietroom · Quietroom',
                'guardian_name' => 'Aya Pham Quietroom',
                'attendance_pct' => 12,
                'enrolled_on' => '2026-12-16',
                'window_start' => '2026-12-16 09:15:00',
                'sequence_no' => 12
            ]
        );
        SupplierManagerEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Supplier Manager Education party 3 · Wei Tan Quietroom · Quietroom'],
            [
                'learner_name' => 'Supplier Manager Education party 3 · Wei Tan Quietroom · Quietroom',
                'guardian_name' => 'Wei Tan Quietroom',
                'attendance_pct' => 17,
                'enrolled_on' => '2026-12-17',
                'window_start' => '2026-12-17 10:15:00',
                'sequence_no' => 17
            ]
        );
        SupplierManagerEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Supplier Manager Education party 4 · Haruto Pham Quietroom · Quietroom'],
            [
                'learner_name' => 'Supplier Manager Education party 4 · Haruto Pham Quietroom · Quietroom',
                'guardian_name' => 'Haruto Pham Quietroom',
                'attendance_pct' => 22,
                'enrolled_on' => '2026-12-18',
                'window_start' => '2026-12-18 11:15:00',
                'sequence_no' => 22
            ]
        );
        SupplierManagerEducationCash::query()->updateOrCreate(
            ['currency_code' => 'Supplier Manager Education cash 1 · Linh Tan Quietroom · Quietroom'],
            [
                'currency_code' => 'Supplier Manager Education cash 1 · Linh Tan Quietroom · Quietroom',
                'money_note' => 'Supplier Manager Education cash 1 · Linh Tan Quietroom · Quietroom is a education row for Quietroom in Hanoi, Vietnam. The amount on this row is 2197.00 VND. It belongs on the Money · Quietroom book and is not reused by another application.',
                'due_on' => '2026-12-15',
                'net_amount' => 2197.00,
                'paid_amount' => 2197.00,
                'money_state' => 'draft'
            ]
        );
        SupplierManagerEducationCash::query()->updateOrCreate(
            ['currency_code' => 'Supplier Manager Education cash 2 · Jiwoo Pham Quietroom · Quietroom'],
            [
                'currency_code' => 'Supplier Manager Education cash 2 · Jiwoo Pham Quietroom · Quietroom',
                'money_note' => 'Supplier Manager Education cash 2 · Jiwoo Pham Quietroom · Quietroom is a education row for Quietroom in Hanoi, Vietnam. The amount on this row is 2221.00 VND. It belongs on the Money · Quietroom book and is not reused by another application.',
                'due_on' => '2026-12-16',
                'net_amount' => 2221.00,
                'paid_amount' => 2221.00,
                'money_state' => 'sent'
            ]
        );
        SupplierManagerEducationCash::query()->updateOrCreate(
            ['currency_code' => 'Supplier Manager Education cash 3 · An Tan Quietroom · Quietroom'],
            [
                'currency_code' => 'Supplier Manager Education cash 3 · An Tan Quietroom · Quietroom',
                'money_note' => 'Supplier Manager Education cash 3 · An Tan Quietroom · Quietroom is a education row for Quietroom in Hanoi, Vietnam. The amount on this row is 2245.00 VND. It belongs on the Money · Quietroom book and is not reused by another application.',
                'due_on' => '2026-12-17',
                'net_amount' => 2245.00,
                'paid_amount' => 2245.00,
                'money_state' => 'partial'
            ]
        );
        SupplierManagerEducationCash::query()->updateOrCreate(
            ['currency_code' => 'Supplier Manager Education cash 4 · Riku Pham Quietroom · Quietroom'],
            [
                'currency_code' => 'Supplier Manager Education cash 4 · Riku Pham Quietroom · Quietroom',
                'money_note' => 'Supplier Manager Education cash 4 · Riku Pham Quietroom · Quietroom is a education row for Quietroom in Hanoi, Vietnam. The amount on this row is 2269.00 VND. It belongs on the Money · Quietroom book and is not reused by another application.',
                'due_on' => '2026-12-18',
                'net_amount' => 2269.00,
                'paid_amount' => 2269.00,
                'money_state' => 'paid'
            ]
        );
        SupplierManagerEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Supplier Manager Education crew 1 · Hana Tan Quietroom · Quietroom'],
            [
                'phone_no' => 'Supplier Manager Education crew 1 · Hana Tan Quietroom · Quietroom',
                'station_name' => 'Hana Tan Quietroom',
                'overtime_ok' => true,
                'crew_note' => 'Supplier Manager Education crew 1 · Hana Tan Quietroom · Quietroom is a education row for Quietroom in Hanoi, Vietnam. The amount on this row is 2208.00 VND. It belongs on the Crew · Hanoi book and is not reused by another application.',
                'language_name' => 'Hana Tan Quietroom',
                'hourly_rate' => 2208.00
            ]
        );
        SupplierManagerEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Supplier Manager Education crew 2 · Kenji Pham Quietroom · Quietroom'],
            [
                'phone_no' => 'Supplier Manager Education crew 2 · Kenji Pham Quietroom · Quietroom',
                'station_name' => 'Kenji Pham Quietroom',
                'overtime_ok' => false,
                'crew_note' => 'Supplier Manager Education crew 2 · Kenji Pham Quietroom · Quietroom is a education row for Quietroom in Hanoi, Vietnam. The amount on this row is 2232.00 VND. It belongs on the Crew · Hanoi book and is not reused by another application.',
                'language_name' => 'Kenji Pham Quietroom',
                'hourly_rate' => 2232.00
            ]
        );
        SupplierManagerEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Supplier Manager Education crew 3 · Mei Tan Quietroom · Quietroom'],
            [
                'phone_no' => 'Supplier Manager Education crew 3 · Mei Tan Quietroom · Quietroom',
                'station_name' => 'Mei Tan Quietroom',
                'overtime_ok' => true,
                'crew_note' => 'Supplier Manager Education crew 3 · Mei Tan Quietroom · Quietroom is a education row for Quietroom in Hanoi, Vietnam. The amount on this row is 2256.00 VND. It belongs on the Crew · Hanoi book and is not reused by another application.',
                'language_name' => 'Mei Tan Quietroom',
                'hourly_rate' => 2256.00
            ]
        );
        SupplierManagerEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Supplier Manager Education crew 4 · Sora Pham Quietroom · Quietroom'],
            [
                'phone_no' => 'Supplier Manager Education crew 4 · Sora Pham Quietroom · Quietroom',
                'station_name' => 'Sora Pham Quietroom',
                'overtime_ok' => false,
                'crew_note' => 'Supplier Manager Education crew 4 · Sora Pham Quietroom · Quietroom is a education row for Quietroom in Hanoi, Vietnam. The amount on this row is 2280.00 VND. It belongs on the Crew · Hanoi book and is not reused by another application.',
                'language_name' => 'Sora Pham Quietroom',
                'hourly_rate' => 2280.00
            ]
        );
        SupplierManagerEducationSupply::query()->updateOrCreate(
            ['contact_name' => 'Supplier Manager Education supply 1 · Minh Tan Quietroom · Quietroom'],
            [
                'contact_name' => 'Supplier Manager Education supply 1 · Minh Tan Quietroom · Quietroom',
                'contract_until' => '2026-12-15',
                'quality_ok' => true,
                'pack_qty' => 7,
                'lead_days' => 7,
                'preferred' => true
            ]
        );
        SupplierManagerEducationSupply::query()->updateOrCreate(
            ['contact_name' => 'Supplier Manager Education supply 2 · Aya Pham Quietroom · Quietroom'],
            [
                'contact_name' => 'Supplier Manager Education supply 2 · Aya Pham Quietroom · Quietroom',
                'contract_until' => '2026-12-16',
                'quality_ok' => false,
                'pack_qty' => 12,
                'lead_days' => 12,
                'preferred' => false
            ]
        );
        SupplierManagerEducationSupply::query()->updateOrCreate(
            ['contact_name' => 'Supplier Manager Education supply 3 · Wei Tan Quietroom · Quietroom'],
            [
                'contact_name' => 'Supplier Manager Education supply 3 · Wei Tan Quietroom · Quietroom',
                'contract_until' => '2026-12-17',
                'quality_ok' => true,
                'pack_qty' => 17,
                'lead_days' => 17,
                'preferred' => true
            ]
        );
        SupplierManagerEducationSupply::query()->updateOrCreate(
            ['contact_name' => 'Supplier Manager Education supply 4 · Haruto Pham Quietroom · Quietroom'],
            [
                'contact_name' => 'Supplier Manager Education supply 4 · Haruto Pham Quietroom · Quietroom',
                'contract_until' => '2026-12-18',
                'quality_ok' => false,
                'pack_qty' => 22,
                'lead_days' => 22,
                'preferred' => false
            ]
        );
        SupplierManagerEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Supplier Manager Education diary 1 · Linh Tan Quietroom · Quietroom'],
            [
                'owner_name' => 'Supplier Manager Education diary 1 · Linh Tan Quietroom · Quietroom',
                'closed_flag' => true,
                'entry_body' => 'Supplier Manager Education diary 1 · Linh Tan Quietroom · Quietroom is a education row for Quietroom in Hanoi, Vietnam. The amount on this row is 2230.00 VND. It belongs on the Diary · Quietroom book and is not reused by another application.',
                'severity' => 'info',
                'minutes_spent' => 7,
                'cost_impact' => 2230.00
            ]
        );
        SupplierManagerEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Supplier Manager Education diary 2 · Jiwoo Pham Quietroom · Quietroom'],
            [
                'owner_name' => 'Supplier Manager Education diary 2 · Jiwoo Pham Quietroom · Quietroom',
                'closed_flag' => false,
                'entry_body' => 'Supplier Manager Education diary 2 · Jiwoo Pham Quietroom · Quietroom is a education row for Quietroom in Hanoi, Vietnam. The amount on this row is 2254.00 VND. It belongs on the Diary · Quietroom book and is not reused by another application.',
                'severity' => 'watch',
                'minutes_spent' => 12,
                'cost_impact' => 2254.00
            ]
        );
        SupplierManagerEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Supplier Manager Education diary 3 · An Tan Quietroom · Quietroom'],
            [
                'owner_name' => 'Supplier Manager Education diary 3 · An Tan Quietroom · Quietroom',
                'closed_flag' => true,
                'entry_body' => 'Supplier Manager Education diary 3 · An Tan Quietroom · Quietroom is a education row for Quietroom in Hanoi, Vietnam. The amount on this row is 2278.00 VND. It belongs on the Diary · Quietroom book and is not reused by another application.',
                'severity' => 'act',
                'minutes_spent' => 17,
                'cost_impact' => 2278.00
            ]
        );
        SupplierManagerEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Supplier Manager Education diary 4 · Riku Pham Quietroom · Quietroom'],
            [
                'owner_name' => 'Supplier Manager Education diary 4 · Riku Pham Quietroom · Quietroom',
                'closed_flag' => false,
                'entry_body' => 'Supplier Manager Education diary 4 · Riku Pham Quietroom · Quietroom is a education row for Quietroom in Hanoi, Vietnam. The amount on this row is 2302.00 VND. It belongs on the Diary · Quietroom book and is not reused by another application.',
                'severity' => 'stop',
                'minutes_spent' => 22,
                'cost_impact' => 2302.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'supplier-manager-education-open'],
            [
                'title' => 'How Quietroom opens Supplier Manager Education',
                'excerpt' => 'Open Quietroom when the campus in Hanoi needs Supplier Manager Education handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Quietroom in Hanoi runs Supplier Manager Education from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'supplier-manager-education-monday'],
            [
                'title' => 'Supplier Manager Education Monday checklist',
                'category' => 'education',
                'body' => 'Open Supplier Manager Education, then Money · Quietroom, then Diary · Quietroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
