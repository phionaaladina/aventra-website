<?php

namespace App\Filament\Resources\Enquiries\Pages;

use App\Filament\Resources\Enquiries\EnquiryResource;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Support\Htmlable;

class ListEnquiries extends ListRecords
{
    protected static string $resource = EnquiryResource::class;

    public function getSubheading(): string|Htmlable|null
    {
        return 'Messages sent through the website forms, newest first.';
    }
}
