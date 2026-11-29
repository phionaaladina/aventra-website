<?php

namespace App\Filament\Resources\Enquiries\Tables;

use App\EnquiryForm;
use App\Filament\Resources\Enquiries\Actions\EnquiryActions;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EnquiriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Received')
                    ->since()
                    ->dateTimeTooltip()
                    ->sortable(),
                TextColumn::make('full_name')
                    ->label('Name')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('programme_interest')
                    ->label('About')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('form_type')
                    ->label('Form')
                    ->badge(),
                TextColumn::make('replies_count')
                    ->label('Replied')
                    ->counts('replies')
                    ->badge()
                    ->formatStateUsing(fn (int $state): string => $state > 0 ? 'Replied' : 'Not yet')
                    ->color(fn (int $state): string => $state > 0 ? 'success' : 'gray')
                    ->sortable(),
                TextColumn::make('email')
                    ->searchable()
                    ->copyable()
                    ->placeholder('—'),
                TextColumn::make('phone')
                    ->searchable()
                    ->copyable()
                    ->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('form_type')
                    ->label('Form')
                    ->options(EnquiryForm::filterOptions()),
            ])
            ->recordActions([
                EnquiryActions::replyByEmail()->iconButton()->tooltip('Reply by email'),
                EnquiryActions::whatsapp()->iconButton()->tooltip('WhatsApp'),
                ViewAction::make()->iconButton()->icon(Heroicon::OutlinedEye)->tooltip('View'),
                EditAction::make()->iconButton()->icon(Heroicon::OutlinedPencilSquare)->tooltip('Edit'),
                DeleteAction::make()->iconButton()->icon(Heroicon::OutlinedTrash)->tooltip('Delete'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
