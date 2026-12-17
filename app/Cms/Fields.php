<?php

namespace App\Cms;

use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Slider;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ViewField;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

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
            // Straight from a phone or camera a photo is far larger than any screen: shrink it before it is sent
            ->automaticallyResizeImagesMode('contain')
            ->automaticallyResizeImagesToWidth('2000')
            ->automaticallyResizeImagesToHeight('2000')
            ->automaticallyUpscaleImagesWhenResizing(false)
            ->saveUploadedFileUsing(function (FileUpload $component, TemporaryUploadedFile $file): ?string {
                $path = $component->saveUploadedFile($file);

                if ($path !== null) {
                    WebPhoto::make($path);
                }

                return $path;
            })
            ->openable();
    }

    public static function video(string $name, string $label): FileUpload
    {
        return FileUpload::make($name)
            ->label($label)
            ->helperText('MP4 video, up to 20 MB. Keep it short (10–20 seconds), without sound and in 720p quality. Under 4 MB is best: bigger videos start slowly on phones. An online video compressor can make a video smaller.')
            ->disk('site')
            ->directory('videos/uploads')
            ->visibility('public')
            ->acceptedFileTypes(['video/mp4'])
            ->maxSize(20480)
            // Phone videos keep their index at the end, so browsers would download the whole file before playing
            ->saveUploadedFileUsing(function (FileUpload $component, TemporaryUploadedFile $file): ?string {
                VideoFastStart::apply($file->getRealPath());

                return $component->saveUploadedFile($file);
            });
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
    public static function photo(string $image, string $alt, string $label, bool $required = true, ?string $legacyPosition = null): Fieldset
    {
        return Fieldset::make($label)
            ->schema([
                self::image($image, 'Photo', required: $required),
                self::alt($alt),
                self::adjust($image, $legacyPosition),
            ])
            ->columns(1)
            ->columnSpan(1);
    }

    /**
     * An older "focus point" setting (e.g. "center 8%"). It is kept, hidden, so photos placed with it stay placed;
     * the "Adjust" sliders (see adjust()) start from it and take over once used.
     */
    public static function focus(string $name = 'position'): Hidden
    {
        return Hidden::make($name);
    }

    /**
     * Sliders to move a photo or video inside its frame, zoom in, and (for videos) set the playback speed,
     * with a live preview. Stored beside the file as "{key}_x", "{key}_y", "{key}_zoom" and "{key}_speed"
     * (read on the site by App\Cms\Media). Switching "Adjust" off puts the photo back to how it comes.
     */
    public static function adjust(string $key, ?string $legacyPosition = null, bool $video = false): Group
    {
        $toggle = "{$key}_adjust";
        $isOn = fn (Get $get): bool => (bool) $get($toggle);
        // Set while the form loads (not saved): whether this adjustment was saved switched on, as opposed to switched on
        // just now because of an older focus point setting
        $savedOn = "{$key}_saved_on";
        // A slider with no saved value starts at its default, or for the focus point at the older "focus point" setting
        $slider = fn (string $name, string $label, float $min, float $max, float $step, float $default, ?int $legacyAxis = null) => Slider::make($name)
            ->label($label)
            ->range($min, $max)
            ->step($step)
            ->decimalPlaces($step < 1 ? 2 : 0)
            ->default($default)
            ->afterStateHydrated(function (Slider $component, mixed $state, Get $get) use ($default, $legacyAxis, $legacyPosition, $savedOn): void {
                // An empty slider reads as 0, so only an adjustment that was saved switched on is kept as it is
                if ($get($savedOn) === true && is_numeric($state) && $state >= $component->getMinValue()) {
                    return;
                }
                $legacy = $legacyAxis !== null && $legacyPosition !== null ? Media::parsePosition($get($legacyPosition)) : null;
                $component->state($legacy[$legacyAxis] ?? $default);
            })
            ->tooltips()
            ->live(debounce: 250)
            ->visible($isOn)
            ->dehydrated($isOn)
            ->columnSpanFull();

        $fields = [
            Toggle::make($toggle)
                ->label($video ? 'Adjust position, zoom and speed' : 'Adjust position and zoom')
                ->helperText('Move the '.($video ? 'video' : 'photo').' inside its frame or zoom in, so the important part shows. Switch off to show it as it comes.')
                ->live()
                ->afterStateHydrated(function (Toggle $component, mixed $state, Get $get, Set $set) use ($legacyPosition, $savedOn): void {
                    $set($savedOn, $state === true);
                    // Switched on when saved on, or when the photo was placed with the older focus point setting
                    // (switching it off clears that older setting, see below)
                    $component->state($state === true || ($legacyPosition !== null && filled($get($legacyPosition))));
                })
                ->afterStateUpdated(function (bool $state, Set $set) use ($legacyPosition): void {
                    if (! $state && $legacyPosition !== null) {
                        $set($legacyPosition, null);
                    }
                })
                ->columnSpanFull(),
            ViewField::make("{$key}_preview")
                ->view('filament.fields.media-preview')
                ->viewData(fn (Get $get): array => [
                    'url' => self::fileUrl($get($key)),
                    'isVideo' => $video,
                    'css' => Media::css(Media::frame([
                        "{$key}_x" => $get("{$key}_x") ?? 50,
                        "{$key}_y" => $get("{$key}_y") ?? 50,
                        "{$key}_zoom" => $get("{$key}_zoom"),
                    ], $key)),
                    'speed' => Media::speed(["{$key}_speed" => $get("{$key}_speed")], $key),
                ])
                ->visible($isOn)
                ->dehydrated(false)
                ->columnSpanFull(),
            $slider("{$key}_x", 'Move left ↔ right (%)', 0, 100, 1, 50, 0),
            $slider("{$key}_y", 'Move up ↕ down (%)', 0, 100, 1, 50, 1),
            $slider("{$key}_zoom", 'Zoom in (%)', Media::MIN_ZOOM, Media::MAX_ZOOM, 5, Media::MIN_ZOOM),
        ];

        if ($video) {
            $fields[] = $slider("{$key}_speed", 'Playback speed (1 = normal, lower = slower)', Media::MIN_SPEED, Media::MAX_SPEED, 0.05, 1);
        }

        return Group::make($fields)->columnSpanFull();
    }

    /**
     * The web address of an uploaded (or just-chosen) file, for the admin preview.
     */
    private static function fileUrl(mixed $state): ?string
    {
        $file = is_array($state) ? (array_values($state)[0] ?? null) : $state;

        if ($file instanceof TemporaryUploadedFile) {
            try {
                return $file->temporaryUrl();
            } catch (\Throwable) {
                return null;
            }
        }

        return is_string($file) && $file !== '' ? asset($file) : null;
    }

    public static function link(string $name, string $label = 'Button goes to', bool $required = true): Select
    {
        return Select::make($name)
            ->label($label)
            ->helperText('Not in the list? Press + to use another web address.')
            // An address typed in by hand is not in the list, so it is added to keep it selected
            ->options(fn (Select $component): array => Links::options() + self::typedAddress($component->getRawState()))
            ->searchable()
            ->required($required)
            ->createOptionForm([
                TextInput::make('address')
                    ->label('Web address')
                    ->helperText('Start with https:// for a website, mailto: for an email address or tel: for a phone number.')
                    ->required()
                    ->maxLength(255)
                    ->regex(Links::ADDRESS),
            ])
            ->createOptionModalHeading('Go to another web address')
            ->createOptionAction(fn (Action $action): Action => $action->tooltip('Use another web address'))
            ->createOptionUsing(fn (array $data): string => $data['address']);
    }

    /**
     * @return array<string, string>
     */
    private static function typedAddress(mixed $link): array
    {
        return is_string($link) && preg_match(Links::ADDRESS, $link) ? [$link => $link] : [];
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
            self::adjust('image', 'position'),
            Select::make('text')
                ->label('Text colour on the banner')
                ->helperText('Choose dark text when the left side of the photo is light, so the title stays easy to read.')
                ->options([
                    'light' => 'White text (for darker photos)',
                    'dark' => 'Dark text (for light photos)',
                ])
                ->default('light')
                ->selectablePlaceholder(false),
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
            self::focus(),
            self::adjust('image', 'position')
                ->visible(fn (Get $get): bool => $get('style') !== 'plain'),
            self::text('credit', 'Photo credit', 'Only needed if the photo licence asks you to credit the photographer.')
                ->visible(fn (Get $get): bool => $get('style') === 'cover'),
        ];
    }
}
