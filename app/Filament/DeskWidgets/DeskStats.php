<?php

namespace App\Filament\DeskWidgets;

use App\Models\WeeklyTransportReviewRecord;
use App\Models\WeeklyTransportReviewParty;
use App\Models\WeeklyTransportReviewCash;
use App\Models\WeeklyTransportReviewCrew;
use App\Models\WeeklyTransportReviewSupply;
use App\Models\WeeklyTransportReviewDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Weekly Transport Review', (string) WeeklyTransportReviewRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Weekly Transport Review', (string) WeeklyTransportReviewParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Swiftline', (string) WeeklyTransportReviewCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Berlin', (string) WeeklyTransportReviewCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Weekly Transport Review', (string) WeeklyTransportReviewSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Swiftline', (string) WeeklyTransportReviewDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
