<?php

namespace App\Filament\Resources\Enquiries\Schemas;

use App\Models\Enquiry;
use App\Models\EnquiryReply;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EnquiryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('From')
                    ->schema([
                        TextEntry::make('full_name')->label('Name'),
                        TextEntry::make('email')->label('Email')->placeholder('Not given')->copyable()
                            ->url(fn (?string $state): ?string => $state ? 'mailto:'.$state : null),
                        TextEntry::make('phone')->label('Phone')->placeholder('Not given')->copyable()
                            ->url(fn (?string $state): ?string => $state ? 'tel:'.preg_replace('/[^\d+]/', '', $state) : null),
                        TextEntry::make('created_at')->label('Received')->dateTime('j M Y, H:i'),
                    ])
                    ->columns(2),
                Section::make('Enquiry')
                    ->schema([
                        TextEntry::make('form_type')->label('Form')->badge(),
                        TextEntry::make('programme_interest')->label('About')->placeholder('—'),
                        TextEntry::make('message')
                            ->label('Message')
                            ->placeholder('No message')
                            ->formatStateUsing(fn (?string $state): string => nl2br(e($state)))
                            ->html()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('Replies sent')
                    ->description('Emails sent to them from the admin, newest first.')
                    ->visible(fn (Enquiry $record): bool => $record->replies()->exists())
                    ->schema([
                        RepeatableEntry::make('replies')
                            ->hiddenLabel()
                            ->schema([
                                TextEntry::make('subject')->label('Subject')->weight('bold'),
                                TextEntry::make('created_at')
                                    ->label('Sent')
                                    ->formatStateUsing(fn (EnquiryReply $record): string => $record->created_at->format('j M Y, H:i').($record->sender ? " by {$record->sender->name}" : '')),
                                TextEntry::make('body')
                                    ->label('Message')
                                    ->formatStateUsing(fn (string $state): string => nl2br(e($state)))
                                    ->html()
                                    ->columnSpanFull(),
                            ])
                            ->columns(2),
                    ]),
            ]);
    }
}
