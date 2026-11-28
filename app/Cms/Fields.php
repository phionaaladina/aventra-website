<?php

namespace App\Cms;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Utilities\Get;

/**
 * Plain-language form fields shared by every page blueprint.
 */
class Fields
{
    /**
     * Uploaded photos go to public/images/uploads on the "site" disk, beside the original site images.
     */
    public const IMAGE_DIRECTORY = 'images/uploads';

    public static function text(string $name, string $label, ?string $help = null, bool $required = false): TextInput
    {
        return TextInput::make($name)
            ->label($label)
            ->helperText($help)
            ->required($required)
            ->maxLength(255);
    }

    public static function paragraph(string $name, string $label, ?string $help = null, int $rows = 3, bool $required = false): Textarea
    {
        return Textarea::make($name)
            ->label($label)
            ->helperText($help)
            ->required($required)
            ->rows($rows)
            ->autosize()
            ->maxLength(5000)
            ->columnSpanFull();
    }

    public static function image(string $name, string $label, ?string $help = null, bool $required = false): FileUpload
    {
        return FileUpload::make($name)
            ->label($label)
            ->helperText($help ?? 'JPG, PNG or WebP, up to 5 MB. Landscape photos work best.')
            ->required($required)
            ->disk('site')
            ->directory(self::IMAGE_DIRECTORY)
            ->visibility('public')
            ->image()
            ->imageEditor()
            ->maxSize(5120)
            ->openable();
    }

    public static function video(string $name, string $label): FileUpload
    {
        return FileUpload::make($name)
            ->label($label)
            ->helperText('MP4 video, up to 20 MB. Keep it short (10–20 seconds) and without sound so the page stays fast.')
            ->disk('site')
            ->directory('videos/uploads')
            ->visibility('public')
            ->acceptedFileTypes(['video/mp4'])
            ->maxSize(20480);
    }

    /**
     * The text read aloud to blind visitors (and used by Google) in place of the photo.
     */
    public static function alt(string $name = 'alt', string $label = 'Photo description'): TextInput
    {
        return self::text($name, $label, 'Describe what is in the photo in a short sentence, e.g. "Lion resting on a rock".');
    }

    /**
     * A photo with its description, side by side.
     */
    public static function photo(string $image, string $alt, string $label, bool $required = true): Fieldset
    {
        return Fieldset::make($label)
            ->schema([
                self::image($image, 'Photo', required: $required),
                self::alt($alt),
            ])
            ->columns(1)
            ->columnSpan(1);
    }

    /**
     * Which part of a cropped photo stays in view.
     */
    public static function focus(string $name = 'position', string $label = 'Photo focus point'): Select
    {
        return Select::make($name)
            ->label($label)
            ->helperText('If the important part of the photo is cut off, choose where it is.')
            ->options([
                'center' => 'Middle',
                'center 18%' => 'Near the top',
                'center 25%' => 'Upper middle',
                'center 30%' => 'Slightly above middle',
                'center 75%' => 'Lower middle',
                '25% center' => 'Left',
                '75% center' => 'Right',
                '60% 30%' => 'Upper right',
                '40% 30%' => 'Upper left',
                '85% 40%' => 'Far right',
                'center 52%' => 'Just below middle',
                '50% 62%' => 'Lower centre',
                '60% 35%' => 'Right, slightly up',
                '60% 55%' => 'Right, slightly down',
            ])
            ->placeholder('Middle (default)');
    }

    public static function link(string $name, string $label = 'Button goes to', bool $required = true): Select
    {
        return Select::make($name)
            ->label($label)
            ->options(Links::options())
            ->searchable()
            ->required($required);
    }

    public static function icon(string $name = 'icon'): Select
    {
        return Select::make($name)
            ->label('Icon')
            ->options(Icons::options())
            ->required();
    }

    public static function enquiryForm(string $name = 'enquiry', string $label = 'Button opens'): Select
    {
        return Select::make($name)
            ->label($label)
            ->options(Enquiries::forms())
            ->required();
    }

    /**
     * The small coloured line, main heading and optional intro used at the top of most sections.
     *
     * @return list<TextInput|Textarea>
     */
    public static function heading(bool $intro = false, string $eyebrowName = 'eyebrow', string $titleName = 'title', string $introName = 'intro'): array
    {
        $fields = [
            self::text($eyebrowName, 'Small line above the heading', 'The short coloured text shown above the main heading.'),
            self::text($titleName, 'Heading', required: true),
        ];

        if ($intro) {
            $fields[] = self::paragraph($introName, 'Intro text');
        }

        return $fields;
    }

    /**
     * A list of short lines (bullet points, tags, values).
     */
    public static function lines(string $name, string $label, string $itemLabel = 'Line', ?string $help = null): Repeater
    {
        return Repeater::make($name)
            ->label($label)
            ->helperText($help)
            ->simple(TextInput::make('text')->label($itemLabel)->required()->maxLength(255))
            ->addActionLabel('Add '.strtolower($itemLabel))
            ->reorderableWithButtons()
            ->columnSpanFull();
    }

    /**
     * A list of cards or rows, each with its own fields.
     *
     * @param  array<int, mixed>  $schema
     */
    public static function cards(string $name, string $label, string $itemLabel, array $schema, string $titleKey = 'title'): Repeater
    {
        return Repeater::make($name)
            ->label($label)
            ->schema($schema)
            ->columns(2)
            ->itemLabel(fn (array $state): ?string => $state[$titleKey] ?? null)
            ->addActionLabel('Add '.strtolower($itemLabel))
            ->reorderableWithButtons()
            ->collapsible()
            ->collapsed()
            ->cloneable()
            ->deleteAction(fn ($action) => $action->requiresConfirmation())
            ->columnSpanFull();
    }

    /**
     * Keeps a value that admins should not change (such as a link anchor) when the item is saved.
     */
    public static function keep(string $name): Hidden
    {
        return Hidden::make($name);
    }

    /**
     * The photo banner at the top of every inner page.
     *
     * @return list<mixed>
     */
    public static function pageHero(): array
    {
        return [
            self::text('title', 'Page title', 'The big heading on the banner.', required: true),
            self::text('eyebrow', 'Tagline', 'The short line under the page title.'),
            self::image('image', 'Banner photo', required: true),
            self::alt(),
            self::focus(),
        ];
    }

    /**
     * The closing "call to action" box near the bottom of an inner page.
     *
     * @return list<mixed>
     */
    public static function cta(): array
    {
        return [
            self::text('title', 'Heading', required: true),
            self::text('button', 'Main button text', required: true),
            self::paragraph('text', 'Text', required: true),
            Select::make('style')
                ->label('Box style')
                ->options([
                    'plain' => 'Dark green box, no photo',
                    'photo' => 'White box with the photo on the right',
                    'cover' => 'Photo fills the box, white text on top',
                ])
                ->required()
                ->live(),
            self::image('image', 'Photo')
                ->visible(fn (Get $get): bool => $get('style') !== 'plain'),
            self::focus()
                ->visible(fn (Get $get): bool => $get('style') === 'cover'),
            self::text('credit', 'Photo credit', 'Only needed if the photo licence asks you to credit the photographer.')
                ->visible(fn (Get $get): bool => $get('style') === 'cover'),
        ];
    }
}
