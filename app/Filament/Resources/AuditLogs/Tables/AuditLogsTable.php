<?php

namespace App\Filament\Resources\AuditLogs\Tables;

use App\Models\AuditLog;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AuditLogsTable
{
    /**
     * Badge colour per kind of entry: problems stand out, routine entries stay quiet.
     *
     * @var array<string, string>
     */
    private const COLOURS = [
        'sign_in_failed' => 'danger',
        'enquiry_deleted' => 'danger',
        'staff_deleted' => 'danger',
        'password_reset_requested' => 'warning',
        'password_reset' => 'warning',
        'staff_added' => 'warning',
        'staff_edited' => 'warning',
        'content_edited' => 'primary',
        'enquiry_replied' => 'primary',
        'enquiry_received' => 'success',
        'signed_in' => 'success',
    ];

    public static function configure(Table $table, bool $compact = false): Table
    {
        return $table
            ->query(AuditLog::query()->with('user'))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('When')
                    ->since()
                    ->dateTimeTooltip('j M Y, H:i:s')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Who')
                    ->placeholder('Website / not signed in')
                    ->searchable(),
                TextColumn::make('event')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (AuditLog $record): string => $record->eventLabel())
                    ->color(fn (string $state): string => self::COLOURS[$state] ?? 'gray'),
                TextColumn::make('description')
                    ->label('What happened')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('ip_address')
                    ->label('IP address')
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: $compact)
                    ->copyable(),
            ])
            ->filters($compact ? [] : [
                SelectFilter::make('event')
                    ->label('Type')
                    ->options(AuditLog::EVENTS)
                    ->multiple(),
                SelectFilter::make('user')
                    ->label('Staff member')
                    ->relationship('user', 'name'),
                Filter::make('created_at')
                    ->label('Date')
                    ->schema([
                        DatePicker::make('from')->label('From'),
                        DatePicker::make('until')->label('Until'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['from'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('created_at', '>=', $date))
                        ->when($data['until'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('created_at', '<=', $date))),
            ])
            ->paginated($compact ? false : [25, 50, 100]);
    }
}
