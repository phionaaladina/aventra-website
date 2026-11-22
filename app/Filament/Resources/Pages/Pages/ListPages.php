<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\PageResource;
use App\Models\Page;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Support\Htmlable;

class ListPages extends ListRecords
{
    protected static string $resource = PageResource::class;

    public function mount(): void
    {
        // Every page in the blueprint list should be editable, even on a fresh database
        Page::createMissing();

        parent::mount();
    }

    public function getSubheading(): string|Htmlable|null
    {
        return 'Choose a page to change its words and photos.';
    }
}
