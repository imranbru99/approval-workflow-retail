<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ApprovalWorkflowRetailRecord;
use App\Models\ApprovalWorkflowRetailParty;
use App\Models\ApprovalWorkflowRetailCash;
use App\Models\ApprovalWorkflowRetailCrew;
use App\Models\ApprovalWorkflowRetailSupply;
use App\Models\ApprovalWorkflowRetailDiary;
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
                'name' => 'Swiftworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+21200000075',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@approval-workflow-retail.test'],
            [
                'name' => 'Amara Osei Swiftworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+212000000751',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@approval-workflow-retail.test'],
            [
                'name' => 'Chika Boateng Swiftworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+212000000752',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Swiftworks',
            'legal_name' => 'Swiftworks Approval Workflow Retail',
            'tagline' => 'Approval Workflow Retail in Casablanca',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Morocco',
            'city' => 'Casablanca',
            'currency' => 'MAD',
            'address' => '175 Boulevard Zerktouni, Casablanca, Morocco',
            'timezone' => 'Africa/Casablanca',
            'locale' => 'fr_MA',
            'company_phone' => '+21200000075',
            'company_email' => 'hello@approval-workflow-retail.test',
            'whatsapp' => '21200000075',
            'service_area' => 'Casablanca, Morocco',
            'tax_name' => 'VAT',
            'tax_rate' => '20',
            'invoice_prefix' => 'SWIF-0075',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ApprovalWorkflowRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Approval Workflow Retail record 1 · Amara Osei · Swiftworks'],
            [
                'counter_name' => 'Approval Workflow Retail record 1 · Amara Osei · Swiftworks',
                'sku_code' => 'Casablanca SKU 1',
                'aisle_code' => 'Casablanca Aisle 1',
                'reference_code' => 'Casablanca Reference 1',
                'quantity_count' => 77,
                'balance_due' => 1465.00
            ]
        );
        ApprovalWorkflowRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Approval Workflow Retail record 2 · Chika Boateng · Swiftworks'],
            [
                'counter_name' => 'Approval Workflow Retail record 2 · Chika Boateng · Swiftworks',
                'sku_code' => 'Casablanca SKU 2',
                'aisle_code' => 'Casablanca Aisle 2',
                'reference_code' => 'Casablanca Reference 2',
                'quantity_count' => 82,
                'balance_due' => 1489.00
            ]
        );
        ApprovalWorkflowRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Approval Workflow Retail record 3 · Kwame Osei · Swiftworks'],
            [
                'counter_name' => 'Approval Workflow Retail record 3 · Kwame Osei · Swiftworks',
                'sku_code' => 'Casablanca SKU 3',
                'aisle_code' => 'Casablanca Aisle 3',
                'reference_code' => 'Casablanca Reference 3',
                'quantity_count' => 87,
                'balance_due' => 1513.00
            ]
        );
        ApprovalWorkflowRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Approval Workflow Retail record 4 · Amina Boateng · Swiftworks'],
            [
                'counter_name' => 'Approval Workflow Retail record 4 · Amina Boateng · Swiftworks',
                'sku_code' => 'Casablanca SKU 4',
                'aisle_code' => 'Casablanca Aisle 4',
                'reference_code' => 'Casablanca Reference 4',
                'quantity_count' => 2,
                'balance_due' => 1537.00
            ]
        );
        ApprovalWorkflowRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Approval Workflow Retail party 1 · Jelani Osei · Swiftworks'],
            [
                'shopper_name' => 'Approval Workflow Retail party 1 · Jelani Osei · Swiftworks',
                'loyalty_code' => 'Casablanca Loyalty code 1',
                'visit_count' => 77,
                'last_visit_on' => '2026-12-22',
                'external_ref' => 'Casablanca External reference 1',
                'sequence_no' => 77
            ]
        );
        ApprovalWorkflowRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Approval Workflow Retail party 2 · Zuri Boateng · Swiftworks'],
            [
                'shopper_name' => 'Approval Workflow Retail party 2 · Zuri Boateng · Swiftworks',
                'loyalty_code' => 'Casablanca Loyalty code 2',
                'visit_count' => 82,
                'last_visit_on' => '2026-12-23',
                'external_ref' => 'Casablanca External reference 2',
                'sequence_no' => 82
            ]
        );
        ApprovalWorkflowRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Approval Workflow Retail party 3 · Kofi Osei · Swiftworks'],
            [
                'shopper_name' => 'Approval Workflow Retail party 3 · Kofi Osei · Swiftworks',
                'loyalty_code' => 'Casablanca Loyalty code 3',
                'visit_count' => 87,
                'last_visit_on' => '2026-12-24',
                'external_ref' => 'Casablanca External reference 3',
                'sequence_no' => 87
            ]
        );
        ApprovalWorkflowRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Approval Workflow Retail party 4 · Ayo Boateng · Swiftworks'],
            [
                'shopper_name' => 'Approval Workflow Retail party 4 · Ayo Boateng · Swiftworks',
                'loyalty_code' => 'Casablanca Loyalty code 4',
                'visit_count' => 2,
                'last_visit_on' => '2026-12-25',
                'external_ref' => 'Casablanca External reference 4',
                'sequence_no' => 2
            ]
        );
        ApprovalWorkflowRetailCash::query()->updateOrCreate(
            ['money_title' => 'Approval Workflow Retail cash 1 · Imani Osei · Swiftworks'],
            [
                'money_title' => 'Approval Workflow Retail cash 1 · Imani Osei · Swiftworks',
                'issued_on' => '2026-12-22',
                'paid_amount' => 1487.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-22',
                'currency_code' => 'Casablanca Currency 1'
            ]
        );
        ApprovalWorkflowRetailCash::query()->updateOrCreate(
            ['money_title' => 'Approval Workflow Retail cash 2 · Thabo Boateng · Swiftworks'],
            [
                'money_title' => 'Approval Workflow Retail cash 2 · Thabo Boateng · Swiftworks',
                'issued_on' => '2026-12-23',
                'paid_amount' => 1511.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-23',
                'currency_code' => 'Casablanca Currency 2'
            ]
        );
        ApprovalWorkflowRetailCash::query()->updateOrCreate(
            ['money_title' => 'Approval Workflow Retail cash 3 · Nia Osei · Swiftworks'],
            [
                'money_title' => 'Approval Workflow Retail cash 3 · Nia Osei · Swiftworks',
                'issued_on' => '2026-12-24',
                'paid_amount' => 1535.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-24',
                'currency_code' => 'Casablanca Currency 3'
            ]
        );
        ApprovalWorkflowRetailCash::query()->updateOrCreate(
            ['money_title' => 'Approval Workflow Retail cash 4 · Sefu Boateng · Swiftworks'],
            [
                'money_title' => 'Approval Workflow Retail cash 4 · Sefu Boateng · Swiftworks',
                'issued_on' => '2026-12-25',
                'paid_amount' => 1559.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-25',
                'currency_code' => 'Casablanca Currency 4'
            ]
        );
        ApprovalWorkflowRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Approval Workflow Retail crew 1 · Amara Osei Swiftworks · Swiftworks'],
            [
                'crew_name' => 'Approval Workflow Retail crew 1 · Amara Osei Swiftworks · Swiftworks',
                'shift_name' => 'open',
                'station_name' => 'Amara Osei Swiftworks',
                'skill_name' => 'Amara Osei Swiftworks',
                'overtime_ok' => true,
                'badge_code' => 'Casablanca Badge 1'
            ]
        );
        ApprovalWorkflowRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Approval Workflow Retail crew 2 · Chika Boateng Swiftworks · Swiftworks'],
            [
                'crew_name' => 'Approval Workflow Retail crew 2 · Chika Boateng Swiftworks · Swiftworks',
                'shift_name' => 'mid',
                'station_name' => 'Chika Boateng Swiftworks',
                'skill_name' => 'Chika Boateng Swiftworks',
                'overtime_ok' => false,
                'badge_code' => 'Casablanca Badge 2'
            ]
        );
        ApprovalWorkflowRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Approval Workflow Retail crew 3 · Kwame Osei Swiftworks · Swiftworks'],
            [
                'crew_name' => 'Approval Workflow Retail crew 3 · Kwame Osei Swiftworks · Swiftworks',
                'shift_name' => 'close',
                'station_name' => 'Kwame Osei Swiftworks',
                'skill_name' => 'Kwame Osei Swiftworks',
                'overtime_ok' => true,
                'badge_code' => 'Casablanca Badge 3'
            ]
        );
        ApprovalWorkflowRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Approval Workflow Retail crew 4 · Amina Boateng Swiftworks · Swiftworks'],
            [
                'crew_name' => 'Approval Workflow Retail crew 4 · Amina Boateng Swiftworks · Swiftworks',
                'shift_name' => 'night',
                'station_name' => 'Amina Boateng Swiftworks',
                'skill_name' => 'Amina Boateng Swiftworks',
                'overtime_ok' => false,
                'badge_code' => 'Casablanca Badge 4'
            ]
        );
        ApprovalWorkflowRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Approval Workflow Retail supply 1 · Jelani Osei Swiftworks · Swiftworks'],
            [
                'supplier_name' => 'Approval Workflow Retail supply 1 · Jelani Osei Swiftworks · Swiftworks',
                'pack_qty' => 77,
                'last_cost' => 1509.00,
                'next_delivery' => '2026-12-22',
                'contract_until' => '2026-12-22',
                'quality_ok' => true
            ]
        );
        ApprovalWorkflowRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Approval Workflow Retail supply 2 · Zuri Boateng Swiftworks · Swiftworks'],
            [
                'supplier_name' => 'Approval Workflow Retail supply 2 · Zuri Boateng Swiftworks · Swiftworks',
                'pack_qty' => 82,
                'last_cost' => 1533.00,
                'next_delivery' => '2026-12-23',
                'contract_until' => '2026-12-23',
                'quality_ok' => false
            ]
        );
        ApprovalWorkflowRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Approval Workflow Retail supply 3 · Kofi Osei Swiftworks · Swiftworks'],
            [
                'supplier_name' => 'Approval Workflow Retail supply 3 · Kofi Osei Swiftworks · Swiftworks',
                'pack_qty' => 87,
                'last_cost' => 1557.00,
                'next_delivery' => '2026-12-24',
                'contract_until' => '2026-12-24',
                'quality_ok' => true
            ]
        );
        ApprovalWorkflowRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Approval Workflow Retail supply 4 · Ayo Boateng Swiftworks · Swiftworks'],
            [
                'supplier_name' => 'Approval Workflow Retail supply 4 · Ayo Boateng Swiftworks · Swiftworks',
                'pack_qty' => 2,
                'last_cost' => 1581.00,
                'next_delivery' => '2026-12-25',
                'contract_until' => '2026-12-25',
                'quality_ok' => false
            ]
        );
        ApprovalWorkflowRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Approval Workflow Retail diary 1 · Imani Osei Swiftworks · Swiftworks'],
            [
                'entry_title' => 'Approval Workflow Retail diary 1 · Imani Osei Swiftworks · Swiftworks',
                'owner_name' => 'Imani Osei Swiftworks',
                'follow_up_on' => '2026-12-22',
                'closed_flag' => true,
                'cost_impact' => 1520.00,
                'diary_note' => 'Approval Workflow Retail diary 1 · Imani Osei Swiftworks · Swiftworks is a retail row for Swiftworks in Casablanca, Morocco. The amount on this row is 1520.00 MAD. It belongs on the Diary · Swiftworks book and is not reused by another application.'
            ]
        );
        ApprovalWorkflowRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Approval Workflow Retail diary 2 · Thabo Boateng Swiftworks · Swiftworks'],
            [
                'entry_title' => 'Approval Workflow Retail diary 2 · Thabo Boateng Swiftworks · Swiftworks',
                'owner_name' => 'Thabo Boateng Swiftworks',
                'follow_up_on' => '2026-12-23',
                'closed_flag' => false,
                'cost_impact' => 1544.00,
                'diary_note' => 'Approval Workflow Retail diary 2 · Thabo Boateng Swiftworks · Swiftworks is a retail row for Swiftworks in Casablanca, Morocco. The amount on this row is 1544.00 MAD. It belongs on the Diary · Swiftworks book and is not reused by another application.'
            ]
        );
        ApprovalWorkflowRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Approval Workflow Retail diary 3 · Nia Osei Swiftworks · Swiftworks'],
            [
                'entry_title' => 'Approval Workflow Retail diary 3 · Nia Osei Swiftworks · Swiftworks',
                'owner_name' => 'Nia Osei Swiftworks',
                'follow_up_on' => '2026-12-24',
                'closed_flag' => true,
                'cost_impact' => 1568.00,
                'diary_note' => 'Approval Workflow Retail diary 3 · Nia Osei Swiftworks · Swiftworks is a retail row for Swiftworks in Casablanca, Morocco. The amount on this row is 1568.00 MAD. It belongs on the Diary · Swiftworks book and is not reused by another application.'
            ]
        );
        ApprovalWorkflowRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Approval Workflow Retail diary 4 · Sefu Boateng Swiftworks · Swiftworks'],
            [
                'entry_title' => 'Approval Workflow Retail diary 4 · Sefu Boateng Swiftworks · Swiftworks',
                'owner_name' => 'Sefu Boateng Swiftworks',
                'follow_up_on' => '2026-12-25',
                'closed_flag' => false,
                'cost_impact' => 1592.00,
                'diary_note' => 'Approval Workflow Retail diary 4 · Sefu Boateng Swiftworks · Swiftworks is a retail row for Swiftworks in Casablanca, Morocco. The amount on this row is 1592.00 MAD. It belongs on the Diary · Swiftworks book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'approval-workflow-retail-open'],
            [
                'title' => 'How Swiftworks opens Approval Workflow Retail',
                'excerpt' => 'Swiftworks keeps Approval Workflow Retail on one screen so a retail team in Casablanca can see jobs, stock, and cash together.',
                'body' => 'Swiftworks in Casablanca runs Approval Workflow Retail from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'approval-workflow-retail-monday'],
            [
                'title' => 'Approval Workflow Retail Monday checklist',
                'category' => 'retail',
                'body' => 'Open Approval Workflow Retail, then Money · Swiftworks, then Diary · Swiftworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
