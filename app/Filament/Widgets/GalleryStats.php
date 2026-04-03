<?php

namespace App\Filament\Widgets;

use App\Models\Gallery;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class GalleryStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Galleries', Gallery::count()),

           
        ];
    }
}