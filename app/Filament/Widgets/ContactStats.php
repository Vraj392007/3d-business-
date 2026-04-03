<?php

namespace App\Filament\Widgets;

use App\Models\Contact;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ContactStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Contacts', Contact::count()),

            
        ];
    }
}