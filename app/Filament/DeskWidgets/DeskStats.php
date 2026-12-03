<?php

namespace App\Filament\DeskWidgets;

use App\Models\TeamCommunicationConstructionRecord;
use App\Models\TeamCommunicationConstructionParty;
use App\Models\TeamCommunicationConstructionCash;
use App\Models\TeamCommunicationConstructionCrew;
use App\Models\TeamCommunicationConstructionSupply;
use App\Models\TeamCommunicationConstructionDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Team Communication Construction', (string) TeamCommunicationConstructionRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Team Communication Construction', (string) TeamCommunicationConstructionParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Amberyard', (string) TeamCommunicationConstructionCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Johannesburg', (string) TeamCommunicationConstructionCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Team Communication Construction', (string) TeamCommunicationConstructionSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Amberyard', (string) TeamCommunicationConstructionDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
