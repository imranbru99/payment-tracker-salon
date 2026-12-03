<?php

namespace App\Filament\DeskWidgets;

use App\Models\PaymentTrackerSalonRecord;
use App\Models\PaymentTrackerSalonParty;
use App\Models\PaymentTrackerSalonCash;
use App\Models\PaymentTrackerSalonCrew;
use App\Models\PaymentTrackerSalonSupply;
use App\Models\PaymentTrackerSalonDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Payment Tracker Salon', (string) PaymentTrackerSalonRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Payment Tracker Salon', (string) PaymentTrackerSalonParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live party rows')->color('primary'),            Stat::make('Money · Nimbusfield', (string) PaymentTrackerSalonCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Auckland', (string) PaymentTrackerSalonCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Payment Tracker Salon', (string) PaymentTrackerSalonSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Nimbusfield', (string) PaymentTrackerSalonDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live diary rows')->color('primary'),
        ];
    }
}
