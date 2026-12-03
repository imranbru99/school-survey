<?php

namespace App\Filament\DeskWidgets;

use App\Models\SchoolSurveyRecord;
use App\Models\SchoolSurveyParty;
use App\Models\SchoolSurveyCash;
use App\Models\SchoolSurveyCrew;
use App\Models\SchoolSurveySupply;
use App\Models\SchoolSurveyDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('School Survey', (string) SchoolSurveyRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · School Survey', (string) SchoolSurveyParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live party rows')->color('primary'),            Stat::make('Money · Driftroom', (string) SchoolSurveyCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Santiago', (string) SchoolSurveyCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · School Survey', (string) SchoolSurveySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Driftroom', (string) SchoolSurveyDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live diary rows')->color('primary'),
        ];
    }
}
