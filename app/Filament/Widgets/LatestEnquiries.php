<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Enquiries\Actions\EnquiryActions;
use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Models\Enquiry;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

/**
 * The most recent website enquiries on the dashboard; clicking one opens it.
 */
class LatestEnquiries extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = ['default' => 'full', 'lg' => 2];

    protected static ?string $heading = 'Latest enquiries';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Enquiry::query()->withCount('replies')->latest()->limit(6))
            ->paginated(false)
            ->recordUrl(fn (Enquiry $record): string => EnquiryResource::getUrl('view', ['record' => $record]))
            ->emptyStateHeading('No enquiries yet')
            ->emptyStateDescription('Enquiries sent from the website forms will appear here.')
            ->emptyStateIcon(Heroicon::OutlinedInboxArrowDown)
            ->columns([
                TextColumn::make('full_name')
                    ->label('Name')
                    ->weight('bold')
                    ->description(fn (Enquiry $record): ?string => $record->phone ?: $record->email),
                TextColumn::make('programme_interest')
                    ->label('About')
                    ->placeholder('—')
                    ->wrap(),
                TextColumn::make('form_type')
                    ->label('Form')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                TextColumn::make('replies_count')
                    ->label('Replied')
                    ->badge()
                    ->formatStateUsing(fn (int $state): string => $state > 0 ? 'Replied' : 'Not yet')
                    ->color(fn (int $state): string => $state > 0 ? 'success' : 'gray'),
                TextColumn::make('created_at')
                    ->label('Received')
                    ->since()
                    ->dateTimeTooltip(),
            ])
            ->recordActions([
                EnquiryActions::replyByEmail()->iconButton()->tooltip('Reply by email'),
                EnquiryActions::whatsapp()->iconButton()->tooltip('WhatsApp'),
                Action::make('view')
                    ->iconButton()
                    ->icon(Heroicon::OutlinedEye)
                    ->color('gray')
                    ->tooltip('View')
                    ->url(fn (Enquiry $record): string => EnquiryResource::getUrl('view', ['record' => $record])),
                Action::make('edit')
                    ->iconButton()
                    ->icon(Heroicon::OutlinedPencilSquare)
                    ->color('gray')
                    ->tooltip('Edit')
                    ->url(fn (Enquiry $record): string => EnquiryResource::getUrl('edit', ['record' => $record])),
                DeleteAction::make()->iconButton()->icon(Heroicon::OutlinedTrash)->tooltip('Delete'),
            ])
            ->headerActions([
                Action::make('add')
                    ->label('Add enquiry')
                    ->icon(Heroicon::OutlinedPlus)
                    ->link()
                    ->url(EnquiryResource::getUrl('create')),
                Action::make('viewAll')
                    ->label('View all enquiries')
                    ->icon(Heroicon::OutlinedArrowRight)
                    ->iconPosition('after')
                    ->link()
                    ->url(EnquiryResource::getUrl('index')),
            ]);
    }
}
