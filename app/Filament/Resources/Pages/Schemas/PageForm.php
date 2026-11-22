<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Models\Page;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/**
 * Builds the edit form from the page's blueprint: its sections in page order, then the search engine details.
 */
class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components(fn (?Page $record): array => $record ? [
                Group::make($record->blueprint()->sections())
                    ->statePath('content'),
                ...($record->blueprint()->hasSeo() ? [self::seo($record)] : []),
            ] : []);
    }

    public static function seo(Page $record): Section
    {
        return Section::make('Search engines (Google)')
            ->description('How this page appears in Google results and browser tabs. Leave empty to use the standard wording.')
            ->schema([
                TextInput::make('meta_title')
                    ->label('Page title in Google')
                    ->placeholder($record->blueprint()->metaTitle())
                    ->helperText('Around 50–60 characters.')
                    ->maxLength(255),
                Textarea::make('meta_description')
                    ->label('Description in Google')
                    ->placeholder($record->blueprint()->metaDescription())
                    ->helperText('One or two sentences, around 150 characters.')
                    ->rows(3)
                    ->maxLength(500),
            ])
            ->collapsible()
            ->collapsed();
    }
}
