<?php

namespace App\Filament\DeskWidgets;

use App\Models\AgencyDashboardRecord;
use App\Models\AgencyDashboardParty;
use App\Models\AgencyDashboardCash;
use App\Models\AgencyDashboardCrew;
use App\Models\AgencyDashboardSupply;
use App\Models\AgencyDashboardDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Agency Dashboard', (string) AgencyDashboardRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Agency Dashboard', (string) AgencyDashboardParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Fieldfield', (string) AgencyDashboardCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dublin', (string) AgencyDashboardCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Agency Dashboard', (string) AgencyDashboardSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Fieldfield', (string) AgencyDashboardDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
