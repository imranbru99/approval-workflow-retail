<?php

namespace App\Filament\DeskWidgets;

use App\Models\ApprovalWorkflowRetailRecord;
use App\Models\ApprovalWorkflowRetailParty;
use App\Models\ApprovalWorkflowRetailCash;
use App\Models\ApprovalWorkflowRetailCrew;
use App\Models\ApprovalWorkflowRetailSupply;
use App\Models\ApprovalWorkflowRetailDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Approval Workflow Retail', (string) ApprovalWorkflowRetailRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Approval Workflow Retail', (string) ApprovalWorkflowRetailParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live party rows')->color('primary'),            Stat::make('Money · Swiftworks', (string) ApprovalWorkflowRetailCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Casablanca', (string) ApprovalWorkflowRetailCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Approval Workflow Retail', (string) ApprovalWorkflowRetailSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Swiftworks', (string) ApprovalWorkflowRetailDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live diary rows')->color('primary'),
        ];
    }
}
