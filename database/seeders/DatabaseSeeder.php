<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SchoolSurveyRecord;
use App\Models\SchoolSurveyParty;
use App\Models\SchoolSurveyCash;
use App\Models\SchoolSurveyCrew;
use App\Models\SchoolSurveySupply;
use App\Models\SchoolSurveyDiary;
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
                'name' => 'Driftroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5600000380',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@school-survey.test'],
            [
                'name' => 'Mateo Cunha Driftroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+56000003801',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@school-survey.test'],
            [
                'name' => 'Sofia Duarte Driftroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+56000003802',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Driftroom',
            'legal_name' => 'Driftroom School Survey',
            'tagline' => 'School Survey in Santiago',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Chile',
            'city' => 'Santiago',
            'currency' => 'CLP',
            'address' => '480 Avenida Providencia, Santiago, Chile',
            'timezone' => 'America/Santiago',
            'locale' => 'es_CL',
            'company_phone' => '+5600000380',
            'company_email' => 'hello@school-survey.test',
            'whatsapp' => '5600000380',
            'service_area' => 'Santiago, Chile',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'DRIF-0380',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SchoolSurveyRecord::query()->updateOrCreate(
            ['student_code' => 'School Survey record 1 · Mateo Cunha Driftroom · Driftroom'],
            [
                'student_code' => 'School Survey record 1 · Mateo Cunha Driftroom · Driftroom',
                'course_name' => 'Mateo Cunha Driftroom',
                'session_on' => '2026-12-03',
                'class_note' => 'School Survey record 1 · Mateo Cunha Driftroom · Driftroom is a education row for Driftroom in Santiago, Chile. The amount on this row is 2460.00 CLP. It belongs on the School Survey book and is not reused by another application.',
                'handler_name' => 'Mateo Cunha Driftroom',
                'balance_due' => 2460.00
            ]
        );
        SchoolSurveyRecord::query()->updateOrCreate(
            ['student_code' => 'School Survey record 2 · Sofia Duarte Driftroom · Driftroom'],
            [
                'student_code' => 'School Survey record 2 · Sofia Duarte Driftroom · Driftroom',
                'course_name' => 'Sofia Duarte Driftroom',
                'session_on' => '2026-12-04',
                'class_note' => 'School Survey record 2 · Sofia Duarte Driftroom · Driftroom is a education row for Driftroom in Santiago, Chile. The amount on this row is 2484.00 CLP. It belongs on the School Survey book and is not reused by another application.',
                'handler_name' => 'Sofia Duarte Driftroom',
                'balance_due' => 2484.00
            ]
        );
        SchoolSurveyRecord::query()->updateOrCreate(
            ['student_code' => 'School Survey record 3 · Camila Cunha Driftroom · Driftroom'],
            [
                'student_code' => 'School Survey record 3 · Camila Cunha Driftroom · Driftroom',
                'course_name' => 'Camila Cunha Driftroom',
                'session_on' => '2026-12-05',
                'class_note' => 'School Survey record 3 · Camila Cunha Driftroom · Driftroom is a education row for Driftroom in Santiago, Chile. The amount on this row is 2508.00 CLP. It belongs on the School Survey book and is not reused by another application.',
                'handler_name' => 'Camila Cunha Driftroom',
                'balance_due' => 2508.00
            ]
        );
        SchoolSurveyRecord::query()->updateOrCreate(
            ['student_code' => 'School Survey record 4 · Andre Duarte Driftroom · Driftroom'],
            [
                'student_code' => 'School Survey record 4 · Andre Duarte Driftroom · Driftroom',
                'course_name' => 'Andre Duarte Driftroom',
                'session_on' => '2026-12-06',
                'class_note' => 'School Survey record 4 · Andre Duarte Driftroom · Driftroom is a education row for Driftroom in Santiago, Chile. The amount on this row is 2532.00 CLP. It belongs on the School Survey book and is not reused by another application.',
                'handler_name' => 'Andre Duarte Driftroom',
                'balance_due' => 2532.00
            ]
        );
        SchoolSurveyParty::query()->updateOrCreate(
            ['learner_name' => 'School Survey party 1 · Lucia Cunha Driftroom · Driftroom'],
            [
                'learner_name' => 'School Survey party 1 · Lucia Cunha Driftroom · Driftroom',
                'guardian_name' => 'Lucia Cunha Driftroom',
                'attendance_pct' => 22,
                'active_student' => true,
                'reference_code' => 'Santiago Reference 1',
                'due_on' => '2026-12-03'
            ]
        );
        SchoolSurveyParty::query()->updateOrCreate(
            ['learner_name' => 'School Survey party 2 · Diego Duarte Driftroom · Driftroom'],
            [
                'learner_name' => 'School Survey party 2 · Diego Duarte Driftroom · Driftroom',
                'guardian_name' => 'Diego Duarte Driftroom',
                'attendance_pct' => 27,
                'active_student' => false,
                'reference_code' => 'Santiago Reference 2',
                'due_on' => '2026-12-04'
            ]
        );
        SchoolSurveyParty::query()->updateOrCreate(
            ['learner_name' => 'School Survey party 3 · Valentina Cunha Driftroom · Driftroom'],
            [
                'learner_name' => 'School Survey party 3 · Valentina Cunha Driftroom · Driftroom',
                'guardian_name' => 'Valentina Cunha Driftroom',
                'attendance_pct' => 32,
                'active_student' => true,
                'reference_code' => 'Santiago Reference 3',
                'due_on' => '2026-12-05'
            ]
        );
        SchoolSurveyParty::query()->updateOrCreate(
            ['learner_name' => 'School Survey party 4 · Noah Duarte Driftroom · Driftroom'],
            [
                'learner_name' => 'School Survey party 4 · Noah Duarte Driftroom · Driftroom',
                'guardian_name' => 'Noah Duarte Driftroom',
                'attendance_pct' => 37,
                'active_student' => false,
                'reference_code' => 'Santiago Reference 4',
                'due_on' => '2026-12-06'
            ]
        );
        SchoolSurveyCash::query()->updateOrCreate(
            ['reference_code' => 'School Survey cash 1 · Isabella Cunha Driftroom · Driftroom'],
            [
                'reference_code' => 'School Survey cash 1 · Isabella Cunha Driftroom · Driftroom',
                'receipt_sent' => true,
                'late_fee' => 2482.00,
                'due_on' => '2026-12-03',
                'tax_amount' => 2482.00,
                'method_name' => 'cash'
            ]
        );
        SchoolSurveyCash::query()->updateOrCreate(
            ['reference_code' => 'School Survey cash 2 · Leo Duarte Driftroom · Driftroom'],
            [
                'reference_code' => 'School Survey cash 2 · Leo Duarte Driftroom · Driftroom',
                'receipt_sent' => false,
                'late_fee' => 2506.00,
                'due_on' => '2026-12-04',
                'tax_amount' => 2506.00,
                'method_name' => 'card'
            ]
        );
        SchoolSurveyCash::query()->updateOrCreate(
            ['reference_code' => 'School Survey cash 3 · Maya Cunha Driftroom · Driftroom'],
            [
                'reference_code' => 'School Survey cash 3 · Maya Cunha Driftroom · Driftroom',
                'receipt_sent' => true,
                'late_fee' => 2530.00,
                'due_on' => '2026-12-05',
                'tax_amount' => 2530.00,
                'method_name' => 'transfer'
            ]
        );
        SchoolSurveyCash::query()->updateOrCreate(
            ['reference_code' => 'School Survey cash 4 · Owen Duarte Driftroom · Driftroom'],
            [
                'reference_code' => 'School Survey cash 4 · Owen Duarte Driftroom · Driftroom',
                'receipt_sent' => false,
                'late_fee' => 2554.00,
                'due_on' => '2026-12-06',
                'tax_amount' => 2554.00,
                'method_name' => 'credit'
            ]
        );
        SchoolSurveyCrew::query()->updateOrCreate(
            ['station_name' => 'School Survey crew 1 · Mateo Cunha Driftroom · Driftroom'],
            [
                'station_name' => 'School Survey crew 1 · Mateo Cunha Driftroom · Driftroom',
                'skill_name' => 'Mateo Cunha Driftroom',
                'emergency_name' => 'Mateo Cunha Driftroom',
                'hourly_rate' => 2493.00,
                'hours_week' => 22,
                'active_crew' => true
            ]
        );
        SchoolSurveyCrew::query()->updateOrCreate(
            ['station_name' => 'School Survey crew 2 · Sofia Duarte Driftroom · Driftroom'],
            [
                'station_name' => 'School Survey crew 2 · Sofia Duarte Driftroom · Driftroom',
                'skill_name' => 'Sofia Duarte Driftroom',
                'emergency_name' => 'Sofia Duarte Driftroom',
                'hourly_rate' => 2517.00,
                'hours_week' => 27,
                'active_crew' => false
            ]
        );
        SchoolSurveyCrew::query()->updateOrCreate(
            ['station_name' => 'School Survey crew 3 · Camila Cunha Driftroom · Driftroom'],
            [
                'station_name' => 'School Survey crew 3 · Camila Cunha Driftroom · Driftroom',
                'skill_name' => 'Camila Cunha Driftroom',
                'emergency_name' => 'Camila Cunha Driftroom',
                'hourly_rate' => 2541.00,
                'hours_week' => 32,
                'active_crew' => true
            ]
        );
        SchoolSurveyCrew::query()->updateOrCreate(
            ['station_name' => 'School Survey crew 4 · Andre Duarte Driftroom · Driftroom'],
            [
                'station_name' => 'School Survey crew 4 · Andre Duarte Driftroom · Driftroom',
                'skill_name' => 'Andre Duarte Driftroom',
                'emergency_name' => 'Andre Duarte Driftroom',
                'hourly_rate' => 2565.00,
                'hours_week' => 37,
                'active_crew' => false
            ]
        );
        SchoolSurveySupply::query()->updateOrCreate(
            ['contact_name' => 'School Survey supply 1 · Lucia Cunha Driftroom · Driftroom'],
            [
                'contact_name' => 'School Survey supply 1 · Lucia Cunha Driftroom · Driftroom',
                'min_order' => 22,
                'warehouse_name' => 'Lucia Cunha Driftroom',
                'supply_note' => 'School Survey supply 1 · Lucia Cunha Driftroom · Driftroom is a education row for Driftroom in Santiago, Chile. The amount on this row is 2504.00 CLP. It belongs on the Suppliers · School Survey book and is not reused by another application.',
                'pack_qty' => 22,
                'preferred' => true
            ]
        );
        SchoolSurveySupply::query()->updateOrCreate(
            ['contact_name' => 'School Survey supply 2 · Diego Duarte Driftroom · Driftroom'],
            [
                'contact_name' => 'School Survey supply 2 · Diego Duarte Driftroom · Driftroom',
                'min_order' => 27,
                'warehouse_name' => 'Diego Duarte Driftroom',
                'supply_note' => 'School Survey supply 2 · Diego Duarte Driftroom · Driftroom is a education row for Driftroom in Santiago, Chile. The amount on this row is 2528.00 CLP. It belongs on the Suppliers · School Survey book and is not reused by another application.',
                'pack_qty' => 27,
                'preferred' => false
            ]
        );
        SchoolSurveySupply::query()->updateOrCreate(
            ['contact_name' => 'School Survey supply 3 · Valentina Cunha Driftroom · Driftroom'],
            [
                'contact_name' => 'School Survey supply 3 · Valentina Cunha Driftroom · Driftroom',
                'min_order' => 32,
                'warehouse_name' => 'Valentina Cunha Driftroom',
                'supply_note' => 'School Survey supply 3 · Valentina Cunha Driftroom · Driftroom is a education row for Driftroom in Santiago, Chile. The amount on this row is 2552.00 CLP. It belongs on the Suppliers · School Survey book and is not reused by another application.',
                'pack_qty' => 32,
                'preferred' => true
            ]
        );
        SchoolSurveySupply::query()->updateOrCreate(
            ['contact_name' => 'School Survey supply 4 · Noah Duarte Driftroom · Driftroom'],
            [
                'contact_name' => 'School Survey supply 4 · Noah Duarte Driftroom · Driftroom',
                'min_order' => 37,
                'warehouse_name' => 'Noah Duarte Driftroom',
                'supply_note' => 'School Survey supply 4 · Noah Duarte Driftroom · Driftroom is a education row for Driftroom in Santiago, Chile. The amount on this row is 2576.00 CLP. It belongs on the Suppliers · School Survey book and is not reused by another application.',
                'pack_qty' => 37,
                'preferred' => false
            ]
        );
        SchoolSurveyDiary::query()->updateOrCreate(
            ['location_name' => 'School Survey diary 1 · Isabella Cunha Driftroom · Driftroom'],
            [
                'location_name' => 'School Survey diary 1 · Isabella Cunha Driftroom · Driftroom',
                'follow_up_on' => '2026-12-03',
                'closed_flag' => true,
                'entry_body' => 'School Survey diary 1 · Isabella Cunha Driftroom · Driftroom is a education row for Driftroom in Santiago, Chile. The amount on this row is 2515.00 CLP. It belongs on the Diary · Driftroom book and is not reused by another application.',
                'attachment_ref' => 'Santiago File reference 1',
                'cost_impact' => 2515.00
            ]
        );
        SchoolSurveyDiary::query()->updateOrCreate(
            ['location_name' => 'School Survey diary 2 · Leo Duarte Driftroom · Driftroom'],
            [
                'location_name' => 'School Survey diary 2 · Leo Duarte Driftroom · Driftroom',
                'follow_up_on' => '2026-12-04',
                'closed_flag' => false,
                'entry_body' => 'School Survey diary 2 · Leo Duarte Driftroom · Driftroom is a education row for Driftroom in Santiago, Chile. The amount on this row is 2539.00 CLP. It belongs on the Diary · Driftroom book and is not reused by another application.',
                'attachment_ref' => 'Santiago File reference 2',
                'cost_impact' => 2539.00
            ]
        );
        SchoolSurveyDiary::query()->updateOrCreate(
            ['location_name' => 'School Survey diary 3 · Maya Cunha Driftroom · Driftroom'],
            [
                'location_name' => 'School Survey diary 3 · Maya Cunha Driftroom · Driftroom',
                'follow_up_on' => '2026-12-05',
                'closed_flag' => true,
                'entry_body' => 'School Survey diary 3 · Maya Cunha Driftroom · Driftroom is a education row for Driftroom in Santiago, Chile. The amount on this row is 2563.00 CLP. It belongs on the Diary · Driftroom book and is not reused by another application.',
                'attachment_ref' => 'Santiago File reference 3',
                'cost_impact' => 2563.00
            ]
        );
        SchoolSurveyDiary::query()->updateOrCreate(
            ['location_name' => 'School Survey diary 4 · Owen Duarte Driftroom · Driftroom'],
            [
                'location_name' => 'School Survey diary 4 · Owen Duarte Driftroom · Driftroom',
                'follow_up_on' => '2026-12-06',
                'closed_flag' => false,
                'entry_body' => 'School Survey diary 4 · Owen Duarte Driftroom · Driftroom is a education row for Driftroom in Santiago, Chile. The amount on this row is 2587.00 CLP. It belongs on the Diary · Driftroom book and is not reused by another application.',
                'attachment_ref' => 'Santiago File reference 4',
                'cost_impact' => 2587.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'school-survey-open'],
            [
                'title' => 'How Driftroom opens School Survey',
                'excerpt' => 'School Survey at Driftroom is how a Santiago campus opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Driftroom in Santiago runs School Survey from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'school-survey-monday'],
            [
                'title' => 'School Survey Monday checklist',
                'category' => 'education',
                'body' => 'Open School Survey, then Money · Driftroom, then Diary · Driftroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
