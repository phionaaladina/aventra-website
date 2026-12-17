<?php

namespace App\Cms;

use App\Models\Page;
use Filament\Schemas\Components\Section;

/**
 * The choices visitors pick from on the enquiry and application forms (edited under Site-wide settings → Form choices).
 */
class FormChoices
{
    /**
     * Each list with its label in the admin, its starting choices and, for buttons, the one picked to begin with.
     *
     * @var array<string, array{label: string, options: list<string>, start?: string}>
     */
    public const LISTS = [
        'interests' => ['label' => 'General form: programme or service of interest', 'options' => [
            'Study Abroad', 'China Scholarships', 'UK Partial Scholarships', 'IELTS', 'Hospitality Internships',
            'Air Ticketing', 'Visa Application Assistance',
            'Tour Packages', 'Safaris', 'Hotel Bookings & Accommodation', 'Airport Transfers', 'Other enquiry',
        ]],
        'travel_class' => ['label' => 'Air ticket form: travel class', 'options' => ['Economy', 'Premium Economy', 'Business', 'First'], 'start' => 'Economy'],
        'visa_type' => ['label' => 'Visa form: visa type', 'options' => ['Tourist / Visit', 'Business', 'Student', 'Work', 'Transit', 'Family / Spouse'], 'start' => 'Tourist / Visit'],
        'study_level' => ['label' => 'Study abroad form: level of study', 'options' => ['Certificate / Diploma', 'Bachelor’s degree', 'Master’s degree', 'PhD / Doctorate', 'Foundation / Language course', 'Short course']],
        'intake' => ['label' => 'Study abroad form: preferred intake', 'options' => ['January', 'May', 'September', 'Not sure yet'], 'start' => 'Not sure yet'],
        'funding' => ['label' => 'Study abroad form: funding', 'options' => ['Scholarship', 'Self-sponsored', 'Either'], 'start' => 'Either'],
        'trip_type' => ['label' => 'Trip form: type of trip', 'options' => ['Private', 'Family', 'Group', 'Honeymoon', 'Customised holiday'], 'start' => 'Private'],
        'accommodation' => ['label' => 'Trip form: accommodation', 'options' => ['Budget', 'Mid-range', 'Luxury', 'Not sure'], 'start' => 'Mid-range'],
        'hotel_rating' => ['label' => 'Hotel form: hotel standard', 'options' => ['Budget', '3 star', '4 star', '5 star', 'Any'], 'start' => 'Any'],
        'education_level' => ['label' => 'Internship application: level of education', 'options' => ['Secondary school (O-Level)', 'Secondary school (A-Level)', 'Certificate', 'Diploma', 'Bachelor’s degree', 'Master’s degree', 'Other']],
        'area_of_interest' => ['label' => 'Seasonal enquiry: area of interest', 'options' => ['Hospitality', 'Agriculture', 'Other']],
    ];

    /**
     * @return list<Section>
     */
    public static function fields(): array
    {
        return collect(self::LISTS)
            ->map(fn (array $list, string $key): Section => Section::make($list['label'])
                ->schema([Fields::lines($key, $list['label'], 'Choice')->hiddenLabel()->minItems(1)])
                ->columnSpanFull()
                ->collapsible()
                ->collapsed())
            ->values()
            ->all();
    }

    /**
     * @return array<string, list<string>>
     */
    public static function defaults(): array
    {
        return array_map(fn (array $list): array => $list['options'], self::LISTS);
    }

    /**
     * @return list<string>
     */
    public static function options(string $list): array
    {
        return Page::site()->items('form_choices', $list) ?: self::LISTS[$list]['options'];
    }

    /**
     * The choice picked to begin with: the standard one, or the first if that has been removed.
     */
    public static function start(string $list): ?string
    {
        $start = self::LISTS[$list]['start'] ?? null;
        $options = self::options($list);

        return $start === null || in_array($start, $options, true) ? $start : $options[0];
    }
}
