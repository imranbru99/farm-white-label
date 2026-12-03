<?php

namespace App\Filament\DeskWidgets;

use App\Models\FarmWhiteLabelRecord;
use App\Models\FarmWhiteLabelParty;
use App\Models\FarmWhiteLabelCash;
use App\Models\FarmWhiteLabelCrew;
use App\Models\FarmWhiteLabelSupply;
use App\Models\FarmWhiteLabelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Farm White Label', (string) FarmWhiteLabelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Farm White Label', (string) FarmWhiteLabelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live party rows')->color('primary'),            Stat::make('Money · Juniperpost', (string) FarmWhiteLabelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Nairobi', (string) FarmWhiteLabelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Farm White Label', (string) FarmWhiteLabelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Juniperpost', (string) FarmWhiteLabelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live diary rows')->color('primary'),
        ];
    }
}
