<?php

namespace App\Filament\Widgets;

use App\Models\Service;
use Filament\Tables;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class LatestServices extends BaseWidget
{
    protected int|string|array $columnSpan = 'full';

    protected function getTableQuery(): Builder
    {
        return Service::query()->latest()->limit(5);
    }

    protected function getTableColumns(): array
    {
        return [
           

            Tables\Columns\TextColumn::make('title')
                ->searchable()
                ->sortable(),
                
            Tables\Columns\ImageColumn::make('image')
                ->label('Image')
                ->circular(),
         

          

            Tables\Columns\IconColumn::make('is_active')
                ->boolean(),

            Tables\Columns\TextColumn::make('created_at')
                ->dateTime('d M Y'),
        ];
    }
}