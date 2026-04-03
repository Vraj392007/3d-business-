<?php

namespace App\Filament\Widgets;

use App\Models\Gallery;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestGalleries extends BaseWidget
{
    protected static ?string $heading = 'Latest Galleries';

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Gallery::query()->latest()
            )
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),

                    Tables\Columns\ImageColumn::make('image')
                   ->label('Image'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime(),
            ])
            ->paginated(false);
    }
}