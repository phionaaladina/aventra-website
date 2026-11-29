<?php

namespace App\Filament\Resources\Enquiries\Pages;

use App\Filament\Resources\Enquiries\EnquiryResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Contracts\Support\Htmlable;

/**
 * Logging an enquiry that came in by phone, WhatsApp or in person, so it sits alongside the website ones.
 */
class CreateEnquiry extends CreateRecord
{
    protected static string $resource = EnquiryResource::class;

    public function getTitle(): string|Htmlable
    {
        return 'Add an enquiry';
    }

    public function getSubheading(): string|Htmlable|null
    {
        return 'For enquiries taken by phone, WhatsApp or in person.';
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->getRecord()]);
    }
}
