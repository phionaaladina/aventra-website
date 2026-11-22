<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\PageResource;
use App\Models\Page;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

/**
 * @property Page $record
 */
class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    public function getTitle(): string|Htmlable
    {
        return 'Edit: '.$this->record->blueprint()->name();
    }

    public function getSubheading(): string|Htmlable|null
    {
        return 'Open a section to change its words or photos, then press "Save changes". Sections are listed in the order they appear on the page.';
    }

    /**
     * Fill every section with its saved content, or the starting content if it has never been saved.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['content'] = $this->record->contentWithDefaults();

        return $data;
    }

    protected function getHeaderActions(): array
    {
        $routeName = $this->record->blueprint()->routeName();

        return [
            Action::make('viewOnWebsite')
                ->label('View on website')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url($routeName ? route($routeName) : null)
                ->openUrlInNewTab()
                ->visible($routeName !== null),
        ];
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Saved. The website now shows your changes.';
    }
}
