<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\AuditLogs\AuditLogResource;
use App\Filament\Resources\AuditLogs\Tables\AuditLogsTable;
use App\Models\AuditLog;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/**
 * The latest audit log entries on the dashboard, with a link to the full, searchable log.
 */
class RecentActivity extends TableWidget
{
    protected static ?int $sort = 7;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Recent activity';

    public function table(Table $table): Table
    {
        return AuditLogsTable::configure($table, compact: true)
            ->query(AuditLog::query()->with('user')->latest('id')->limit(10))
            ->defaultSort(null)
            ->emptyStateHeading('Nothing recorded yet')
            ->emptyStateDescription('Sign-ins, changes and emails will appear here.')
            ->headerActions([
                Action::make('viewAll')
                    ->label('View full audit log')
                    ->icon(Heroicon::OutlinedArrowRight)
                    ->link()
                    ->url(AuditLogResource::getUrl()),
            ]);
    }
}
