<?php

namespace App\Filament\Resources\Enquiries\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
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
                    ->options([
                        'general enquiry' => 'General enquiry',
                        'destination enquiry' => 'Trip / destination enquiry',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
