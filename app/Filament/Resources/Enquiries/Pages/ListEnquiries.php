<?php

namespace App\Filament\Resources\Enquiries\Pages;

use App\Filament\Resources\Enquiries\EnquiryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

class ListEnquiries extends ListRecords
{
    protected static string $resource = EnquiryResource::class;

    public function getSubheading(): string|Htmlable|null
    {
        return 'Messages sent through the website forms, and any added by hand, newest first.';
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Add enquiry')
                ->icon(Heroicon::OutlinedPlus),
        ];
    }
}
