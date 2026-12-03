<?php

namespace App\Filament\DeskWidgets;

use App\Models\RentCollectionRecord;
use App\Models\RentCollectionParty;
use App\Models\RentCollectionCash;
use App\Models\RentCollectionCrew;
use App\Models\RentCollectionSupply;
use App\Models\RentCollectionDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Rent Collection', (string) RentCollectionRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Rent Collection', (string) RentCollectionParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live party rows')->color('primary'),            Stat::make('Money · Cedartable', (string) RentCollectionCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Osaka', (string) RentCollectionCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Rent Collection', (string) RentCollectionSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Cedartable', (string) RentCollectionDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live diary rows')->color('primary'),
        ];
    }
}
