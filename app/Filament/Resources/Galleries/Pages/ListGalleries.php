<?php

namespace App\Filament\Resources\Galleries\GalleryResource\Pages;

use App\Filament\Resources\Galleries\GalleryResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions;

class ListGalleries extends ListRecords
{
    protected static string $resource = GalleryResource::class;

    // ✅ ADD BUTTON HERE
    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(), // ✅ This adds "Add Gallery" button
        ];
    }
}