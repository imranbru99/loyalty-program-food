<?php

namespace App\Filament\DeskWidgets;

use App\Models\LoyaltyProgramFoodRecord;
use App\Models\LoyaltyProgramFoodParty;
use App\Models\LoyaltyProgramFoodCash;
use App\Models\LoyaltyProgramFoodCrew;
use App\Models\LoyaltyProgramFoodSupply;
use App\Models\LoyaltyProgramFoodDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Loyalty Program Food', (string) LoyaltyProgramFoodRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Loyalty Program Food', (string) LoyaltyProgramFoodParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live party rows')->color('primary'),            Stat::make('Money · Vividworks', (string) LoyaltyProgramFoodCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Austin', (string) LoyaltyProgramFoodCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Loyalty Program Food', (string) LoyaltyProgramFoodSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Vividworks', (string) LoyaltyProgramFoodDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live diary rows')->color('primary'),
        ];
    }
}
