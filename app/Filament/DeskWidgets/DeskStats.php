<?php

namespace App\Filament\DeskWidgets;

use App\Models\SupplierManagerEducationRecord;
use App\Models\SupplierManagerEducationParty;
use App\Models\SupplierManagerEducationCash;
use App\Models\SupplierManagerEducationCrew;
use App\Models\SupplierManagerEducationSupply;
use App\Models\SupplierManagerEducationDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Supplier Manager Education', (string) SupplierManagerEducationRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Supplier Manager Education', (string) SupplierManagerEducationParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live party rows')->color('primary'),            Stat::make('Money · Quietroom', (string) SupplierManagerEducationCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Hanoi', (string) SupplierManagerEducationCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Supplier Manager Education', (string) SupplierManagerEducationSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Quietroom', (string) SupplierManagerEducationDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live diary rows')->color('primary'),
        ];
    }
}
