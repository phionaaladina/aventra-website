<?php

namespace App\Cms;

/**
 * The fonts, sizes and brand colours chosen under Site-wide settings → Fonts and colours, turned into the
 * Google Fonts link and the CSS variables the site's stylesheet reads.
 */
class Theme
{
    /**
     * Google Fonts the admin can pick from. Every one has weights 400–700 and italics, so any choice loads.
     *
     * @var array<string, array{label: string, family: string, fallback: string}>
     */
    public const FONTS = [
        'fraunces' => ['label' => 'Fraunces (serif, the Canva design)', 'family' => 'Fraunces', 'fallback' => 'Georgia, serif'],
        'playfair-display' => ['label' => 'Playfair Display (serif)', 'family' => 'Playfair Display', 'fallback' => 'Georgia, serif'],
        'lora' => ['label' => 'Lora (serif)', 'family' => 'Lora', 'fallback' => 'Georgia, serif'],
        'merriweather' => ['label' => 'Merriweather (serif)', 'family' => 'Merriweather', 'fallback' => 'Georgia, serif'],
        'cormorant-garamond' => ['label' => 'Cormorant Garamond (serif)', 'family' => 'Cormorant Garamond', 'fallback' => 'Georgia, serif'],
        'eb-garamond' => ['label' => 'EB Garamond (serif)', 'family' => 'EB Garamond', 'fallback' => 'Georgia, serif'],
        'source-serif-4' => ['label' => 'Source Serif (serif)', 'family' => 'Source Serif 4', 'fallback' => 'Georgia, serif'],
        'manrope' => ['label' => 'Manrope (plain)', 'family' => 'Manrope', 'fallback' => 'sans-serif'],
        'dm-sans' => ['label' => 'DM Sans (plain)', 'family' => 'DM Sans', 'fallback' => 'sans-serif'],
        'montserrat' => ['label' => 'Montserrat (plain)', 'family' => 'Montserrat', 'fallback' => 'sans-serif'],
        'poppins' => ['label' => 'Poppins (plain)', 'family' => 'Poppins', 'fallback' => 'sans-serif'],
        'inter' => ['label' => 'Inter (plain)', 'family' => 'Inter', 'fallback' => 'sans-serif'],
        'open-sans' => ['label' => 'Open Sans (plain)', 'family' => 'Open Sans', 'fallback' => 'sans-serif'],
        'nunito' => ['label' => 'Nunito (plain, rounded)', 'family' => 'Nunito', 'fallback' => 'sans-serif'],
        'raleway' => ['label' => 'Raleway (plain)', 'family' => 'Raleway', 'fallback' => 'sans-serif'],
        'work-sans' => ['label' => 'Work Sans (plain)', 'family' => 'Work Sans', 'fallback' => 'sans-serif'],
        'roboto' => ['label' => 'Roboto (plain)', 'family' => 'Roboto', 'fallback' => 'sans-serif'],
        'barlow' => ['label' => 'Barlow (plain)', 'family' => 'Barlow', 'fallback' => 'sans-serif'],
    ];

    /**
     * @var array<string, string>
     */
    public const WEIGHTS = ['400' => 'Regular', '500' => 'Medium', '600' => 'Semi-bold', '700' => 'Bold'];

    /**
     * @var array<string, string>
     */
    public const HEADING_SIZES = ['0.85' => 'Smaller', '0.92' => 'A little smaller', '1' => 'Normal', '1.08' => 'A little larger', '1.16' => 'Larger'];

    /**
     * @var array<string, string>
     */
    public const BODY_SIZES = ['1rem' => 'Smaller', '1.075rem' => 'A little smaller', '1.15rem' => 'Normal', '1.225rem' => 'A little larger', '1.3rem' => 'Larger'];

    /**
     * The colour settings and the CSS variables each one sets.
     *
     * @var array<string, list<string>>
     */
    public const COLOURS = [
        'brand_colour' => ['--teal', '--ink'],
        'accent_colour' => ['--gold'],
        'text_colour' => ['--muted'],
        'background_colour' => ['--cream'],
        'hero_highlight_colour' => ['--hero-accent'],
    ];

    /**
     * The starting choices, which match the stylesheet as built.
     *
     * @var array<string, string|bool>
     */
    public const DEFAULTS = [
        'heading_font' => 'fraunces',
        'heading_weight' => '600',
        'heading_italic' => false,
        'heading_size' => '1',
        'body_font' => 'dm-sans',
        'body_weight' => '400',
        'body_italic' => false,
        'body_size' => '1.15rem',
        'brand_colour' => '#168f98',
        'accent_colour' => '#efc33a',
        'text_colour' => '#466267',
        'background_colour' => '#f8f7f2',
        'hero_highlight_colour' => '#f0b545',
    ];

    /**
     * The fonts the layout always needs (page titles, page banners, buttons), as Google Fonts weights.
     *
     * @var array<string, list<string>>
     */
    private const ALWAYS_LOADED = [
        'Montserrat' => ['0,500', '0,600', '0,700'],
        'Manrope' => ['0,500', '0,600', '0,700'],
        'Barlow' => ['0,400', '0,500', '0,600'],
    ];

    /**
     * @param  array<string, mixed>  $settings  The saved "theme" section of the site-wide settings.
     */
    public function __construct(private array $settings) {}

    /**
     * @return array<string, string>
     */
    public static function fontOptions(): array
    {
        return array_map(fn (array $font): string => $font['label'], self::FONTS);
    }

    /**
     * The Google Fonts stylesheet link for the chosen fonts and the fonts the layout always uses.
     */
    public function googleFontsUrl(): string
    {
        $families = self::ALWAYS_LOADED;

        $bodyFamily = $this->font('body_font')['family'];
        $families[$bodyFamily] = [...($families[$bodyFamily] ?? []), '0,400', '0,500', '0,600', '0,700', '1,400', '1,500', '1,600', '1,700'];

        if (! $this->usesBuiltInHeadingFont()) {
            $headingFamily = $this->font('heading_font')['family'];
            $families[$headingFamily] = [...($families[$headingFamily] ?? []), ($this->isOn('heading_italic') ? '1,' : '0,').$this->choice('heading_weight', self::WEIGHTS)];
        }

        $query = collect($families)->map(function (array $styles, string $family): string {
            $styles = array_unique($styles);
            sort($styles);

            return 'family='.str_replace(' ', '+', $family).':ital,wght@'.implode(';', $styles);
        })->implode('&');

        return "https://fonts.googleapis.com/css2?{$query}&display=swap";
    }

    /**
     * The CSS variable declarations (for a :root rule) that differ from the stylesheet's own defaults.
     */
    public function cssVariables(): string
    {
        $variables = [
            '--font-heading' => $this->usesBuiltInHeadingFont() ? null : $this->fontStack('heading_font'),
            '--heading-weight' => $this->choice('heading_weight', self::WEIGHTS),
            '--heading-style' => $this->isOn('heading_italic') ? 'italic' : 'normal',
            '--heading-scale' => $this->choice('heading_size', self::HEADING_SIZES),
            '--font-body' => $this->fontStack('body_font'),
            // Left unset at the defaults, so paragraphs keep inheriting their weight and style as before
            '--body-weight' => $this->choice('body_weight', self::WEIGHTS) === self::DEFAULTS['body_weight'] ? null : $this->choice('body_weight', self::WEIGHTS),
            '--body-style' => $this->isOn('body_italic') ? 'italic' : null,
            '--body-size' => $this->choice('body_size', self::BODY_SIZES),
        ];

        foreach (self::COLOURS as $setting => $names) {
            foreach ($names as $name) {
                $variables[$name] = $this->colour($setting);
            }
        }

        return collect($variables)
            ->filter()
            ->map(fn (string $value, string $name): string => "{$name}: {$value};")
            ->implode(' ');
    }

    /**
     * The default Fraunces Semi-bold is served from the site itself (the exact cut used in the Canva design);
     * any other weight or italic comes from Google Fonts.
     */
    private function usesBuiltInHeadingFont(): bool
    {
        return $this->choice('heading_font', self::FONTS) === 'fraunces'
            && $this->choice('heading_weight', self::WEIGHTS) === '600'
            && ! $this->isOn('heading_italic');
    }

    private function fontStack(string $setting): string
    {
        $font = $this->font($setting);

        return "'{$font['family']}', {$font['fallback']}";
    }

    /**
     * @return array{label: string, family: string, fallback: string}
     */
    private function font(string $setting): array
    {
        return self::FONTS[$this->choice($setting, self::FONTS)];
    }

    /**
     * A saved choice, or the default when nothing (or something unknown) is saved.
     *
     * @param  array<string, mixed>  $options
     */
    private function choice(string $setting, array $options): string
    {
        $value = (string) ($this->settings[$setting] ?? '');

        return array_key_exists($value, $options) ? $value : (string) self::DEFAULTS[$setting];
    }

    private function isOn(string $setting): bool
    {
        return (bool) ($this->settings[$setting] ?? self::DEFAULTS[$setting]);
    }

    /**
     * A saved colour in #rrggbb form, or the default when the value is not a colour.
     */
    private function colour(string $setting): string
    {
        $value = strtolower(trim((string) ($this->settings[$setting] ?? '')));

        return preg_match('/^#[0-9a-f]{6}$/', $value) ? $value : (string) self::DEFAULTS[$setting];
    }
}
