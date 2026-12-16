<?php

namespace App\Cms;

/**
 * The size (in pixels) and thickness of each kind of text, set under Site-wide settings → Fonts and colours.
 *
 * Each kind is saved as "{kind}_size" and "{kind}_weight" in the theme settings. An empty box keeps the stylesheet's
 * own size or thickness, so nothing changes on the website until an admin picks something.
 */
class TextStyles
{
    /**
     * The smallest size any text is allowed to have on a phone, in pixels.
     */
    private const SMALLEST = 11;

    /**
     * The kinds of text. "rules" maps a CSS selector to how big that text is compared with the chosen size (some
     * cards and buttons are a little smaller or larger than the rest), and "phone" is the same for small screens.
     *
     * @var array<string, array{label: string, designed: int, min: int, max: int, weight: string, heading: bool, phone: float, rules: array<string, float>, sample: string, weights?: list<string>}>
     */
    public const KINDS = [
        'banner_title' => [
            'label' => 'Home video headline', 'designed' => 80, 'min' => 36, 'max' => 90, 'weight' => '800', 'heading' => true, 'phone' => 0.84,
            'rules' => ['.hero-slide-title' => 1],
            'sample' => 'Safaris in Uganda',
        ],
        'page_title' => [
            'label' => 'Page titles', 'designed' => 44, 'min' => 26, 'max' => 64, 'weight' => '800', 'heading' => true, 'phone' => 0.82,
            'rules' => ['main h1.display' => 1],
            'sample' => 'Tour Packages',
        ],
        'section_heading' => [
            'label' => 'Section headings', 'designed' => 30, 'min' => 20, 'max' => 48, 'weight' => '700', 'heading' => true, 'phone' => 0.9,
            'rules' => ['main h2.display' => 1],
            'sample' => 'Our Travel Services',
        ],
        'card_heading' => [
            'label' => 'Card headings', 'designed' => 24, 'min' => 16, 'max' => 34, 'weight' => '700', 'heading' => true, 'phone' => 1.1,
            'rules' => ['main h3.display, .trip-tile-title, .service-card-title, .destination-card-name' => 1, '.trip-tile.is-feature .trip-tile-title' => 1.25],
            'sample' => 'Masai Mara, Kenya',
        ],
        'card_text' => [
            'label' => 'Card text', 'designed' => 16, 'min' => 13, 'max' => 22, 'weight' => '400', 'heading' => false, 'phone' => 1.09,
            'rules' => ['.trip-tile-text, .service-card-text, .destination-card-text' => 1],
            'sample' => 'Iconic savannah, big cats and the Great Wildebeest Migration.',
        ],
        'paragraph' => [
            'label' => 'Paragraphs', 'designed' => 18, 'min' => 14, 'max' => 24, 'weight' => '400', 'heading' => false, 'phone' => 1,
            'rules' => ['main .body-copy.text-body, main .body-copy:not([class*="text-["])' => 1],
            'sample' => 'Flights, tours, safaris and practical travel support, planned around your needs.',
        ],
        'button' => [
            'label' => 'Buttons', 'designed' => 16, 'min' => 13, 'max' => 20, 'weight' => '400', 'heading' => false, 'phone' => 1,
            'rules' => ['main .btn, .service-card-btn' => 1, '.trip-tile .trip-tile-cta' => 0.88, '.hero-slide .hero-btn' => 1.2],
            'sample' => 'Explore Safaris',
        ],
        'menu' => [
            'label' => 'Menu at the top', 'designed' => 15, 'min' => 12, 'max' => 16, 'weight' => '400', 'heading' => false, 'phone' => 1.1,
            'rules' => ['.site-header .nav-link, .site-header .nav-cta' => 1, '.mobile-link' => 1.1],
            'sample' => 'Home   Our Services   Tour Packages',
            // Thicker letters would push the Contact button off the screen
            'weights' => ['400', '500', '600'],
        ],
    ];

    /**
     * @param  array<string, mixed>  $settings  The saved "theme" section of the site-wide settings.
     */
    public function __construct(private array $settings) {}

    /**
     * The settings every kind of text starts with: nothing chosen.
     *
     * @return array<string, null>
     */
    public static function defaults(): array
    {
        return collect(self::KINDS)->keys()->flatMap(fn (string $kind): array => ["{$kind}_size" => null, "{$kind}_weight" => null])->all();
    }

    /**
     * The thicknesses a kind of text can have.
     *
     * @return array<string, string>
     */
    public static function weights(string $kind): array
    {
        return array_intersect_key(Theme::WEIGHTS, array_flip(self::KINDS[$kind]['weights'] ?? array_map(strval(...), array_keys(Theme::WEIGHTS))));
    }

    /**
     * The CSS rules for everything the admin has changed (empty when nothing has been).
     */
    public function css(): string
    {
        $css = '';

        foreach (self::KINDS as $kind => $options) {
            $size = $this->size($kind);
            $weight = $this->weight($kind);

            foreach ($options['rules'] as $selector => $scale) {
                if ($size !== null) {
                    $css .= "{$selector} { font-size: {$this->rem($size * $scale)} !important; } ";
                    $css .= "@media (max-width: 767px) { {$selector} { font-size: max(".self::SMALLEST."px, {$this->rem($size * $this->phoneScale($options, $scale))}) !important; } } ";
                }
            }

            if ($weight !== null) {
                // The current page in the menu stays bold
                $selectors = str_replace('.nav-link', '.nav-link:not([aria-current])', implode(', ', array_keys($options['rules'])));
                $css .= "{$selectors} { font-weight: {$weight} !important; } ";
            }
        }

        // In between, the home headline keeps growing with the screen (and on phones stays narrow enough for its longest words), and the menu closes up on small laptops
        if (($size = $this->size('banner_title')) !== null) {
            $css .= '@media (min-width: 768px) { .hero-slide-title { font-size: min('.round($size * 6 / 80, 3)."vw, {$this->rem($size)}) !important; } } ";
            $css .= "@media (max-width: 767px) { .hero-slide-title { font-size: min({$this->rem($size * self::KINDS['banner_title']['phone'])}, calc((100vw - 40px) / 8.7)) !important; } } ";
        }

        if (($size = $this->size('menu')) !== null) {
            $css .= '@media (min-width: 1280px) and (max-width: 1439px) { .site-header .nav-link { font-size: '.round($size * 14 / 15, 2).'px !important; } } ';
        }

        return trim($css);
    }

    /**
     * The inline style of a kind's sample line in the dashboard preview, at its size on a computer.
     */
    public function sampleStyle(string $kind): string
    {
        $size = $this->size($kind) ?? self::KINDS[$kind]['designed'];
        $weight = $this->weight($kind) ?? self::KINDS[$kind]['weight'];

        return "font-size: {$size}px; font-weight: {$weight};";
    }

    public function size(string $kind): ?int
    {
        $value = $this->settings["{$kind}_size"] ?? null;

        return is_numeric($value) ? (int) max(self::KINDS[$kind]['min'], min(self::KINDS[$kind]['max'], round((float) $value))) : null;
    }

    public function weight(string $kind): ?string
    {
        $value = (string) ($this->settings["{$kind}_weight"] ?? '');

        return array_key_exists($value, self::weights($kind)) ? $value : null;
    }

    /**
     * On phones every card is the full width of the screen, so smaller cards no longer need smaller text.
     *
     * @param  array{phone: float}  $options
     */
    private function phoneScale(array $options, float $scale): float
    {
        return $options['phone'] * max(1, $scale);
    }

    /**
     * Rem rather than pixels, so text shrinks with the screen like the rest of the website (1rem is 16px on a computer).
     */
    private function rem(float $pixels): string
    {
        return round($pixels / 16, 4).'rem';
    }
}
