<?php

namespace App\Filament\Resources\Pages\Tables;

use App\Cms\Blueprints;
use App\Models\Page;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->whereIn('slug', array_keys(Blueprints::all())))
            ->defaultSort(fn (Builder $query) => $query->orderByRaw(self::orderBySlugPosition()))
            ->paginated(false)
            ->columns([
                TextColumn::make('slug')
                    ->label('Page')
                    ->formatStateUsing(fn (string $state): string => Blueprints::for($state)->name())
                    ->description(fn (Page $record): string => $record->blueprint()->summary())
                    ->weight('bold')
                    ->wrap(),
                TextColumn::make('updated_at')
                    ->label('Last changed')
                    ->since()
                    ->dateTimeTooltip(),
            ])
            ->recordActions([
                EditAction::make()->label('Edit content'),
                Action::make('viewOnWebsite')
                    ->label('View')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('gray')
                    ->url(fn (Page $record): ?string => $record->blueprint()->routeName() ? route($record->blueprint()->routeName()) : null)
                    ->openUrlInNewTab(),
            ]);
    }

    /**
     * Sorts pages in the blueprint order (Home first, Site-wide settings last) on any database.
     */
    protected static function orderBySlugPosition(): string
    {
        $cases = collect(array_keys(Blueprints::all()))
            ->map(fn (string $slug, int $position) => "WHEN '{$slug}' THEN {$position}")
            ->implode(' ');

        return "CASE slug {$cases} ELSE 99 END";
    }
}
