<?php

namespace App;

/**
 * The website's enquiry forms (the `form_type` each one sends) and the fields each collects,
 * so every enquiry is saved with its details and shown in the admin.
 */
enum EnquiryForm: string
{
    case Flight = 'flight';
    case Visa = 'visa';
    case Study = 'study';
    case Trip = 'trip';
    case Hotel = 'hotel';
    case Transfer = 'transfer';
    case Internship = 'internship';
    case Seasonal = 'seasonal';
    case General = 'general';

    /**
     * How the enquiry is labelled in the admin (stored in `form_type`).
     */
    public function storedName(): string
    {
        return match ($this) {
            self::Flight => 'flight enquiry',
            self::Visa => 'visa enquiry',
            self::Study => 'study abroad enquiry',
            self::Trip => 'trip / destination enquiry',
            self::Hotel => 'hotel enquiry',
            self::Transfer => 'airport transfer enquiry',
            self::Internship => 'internship application',
            self::Seasonal => 'seasonal opportunity enquiry',
            self::General => 'general enquiry',
        };
    }

    /**
     * The form's own fields, in the order they are listed in the saved enquiry.
     *
     * @return array<string, string> field name => label
     */
    public function fields(): array
    {
        return match ($this) {
            self::Flight => [
                'trip_type' => 'Trip type', 'origin' => 'Flying from', 'destination' => 'Flying to',
                'departure' => 'Departure date', 'return_date' => 'Return date',
                'adults' => 'Adults', 'children' => 'Children', 'infants' => 'Infants', 'travel_class' => 'Travel class',
            ],
            self::Visa => [
                'destination' => 'Destination country', 'nationality' => 'Nationality', 'visa_type' => 'Visa type',
                'travel_date' => 'Planned travel date', 'applicants' => 'Applicants',
            ],
            self::Study => [
                'destination' => 'Study destination', 'study_level' => 'Level of study', 'course' => 'Course',
                'intake' => 'Preferred intake', 'funding' => 'Funding',
            ],
            self::Trip => [
                'kind' => 'Package type', 'destination' => 'Destination', 'departure' => 'Departure date', 'return_date' => 'Return date',
                'adults' => 'Adults', 'children' => 'Children', 'rooms' => 'Rooms', 'trip_type' => 'Type of trip', 'accommodation' => 'Accommodation',
            ],
            self::Hotel => [
                'destination' => 'City or destination', 'check_in' => 'Check-in', 'check_out' => 'Check-out',
                'adults' => 'Adults', 'children' => 'Children', 'rooms' => 'Rooms', 'hotel_rating' => 'Hotel standard', 'airport_transfer' => 'Airport transfer',
            ],
            self::Transfer => [
                'transfer_type' => 'Transfer type', 'airport' => 'Airport', 'address' => 'Pick-up / drop-off address',
                'departure' => 'Date', 'transfer_time' => 'Time', 'adults' => 'Travellers', 'bags' => 'Bags',
            ],
            self::Internship => [
                'date_of_birth' => 'Date of birth', 'nationality' => 'Nationality', 'placement' => 'Preferred internship placement',
                'institution' => 'School or institution', 'education_level' => 'Level of education',
            ],
            self::Seasonal => ['nationality' => 'Nationality', 'area_of_interest' => 'Area of interest'],
            self::General => ['destination' => 'Destination country'],
        };
    }

    /**
     * Fields the form marks as required.
     *
     * @return list<string>
     */
    public function requiredFields(): array
    {
        return match ($this) {
            self::Flight => ['origin', 'destination', 'departure'],
            self::Visa, self::Study => ['destination'],
            self::Trip => ['destination', 'departure', 'return_date'],
            self::Hotel => ['destination', 'check_in', 'check_out'],
            self::Transfer => ['airport', 'address', 'departure'],
            self::Internship => ['date_of_birth', 'nationality', 'placement', 'institution', 'education_level'],
            self::Seasonal => ['nationality', 'area_of_interest'],
            self::General => [],
        };
    }

    /**
     * Whether the form asks for both a phone number and an email address (the others need only one of the two).
     */
    public function needsPhoneAndEmail(): bool
    {
        return in_array($this, [self::Internship, self::Seasonal], true);
    }

    /**
     * Whether the visitor's own message is required.
     */
    public function needsMessage(): bool
    {
        return in_array($this, [self::General, self::Seasonal], true);
    }

    /**
     * Admin filter options for every form, keyed by the stored name.
     *
     * @return array<string, string>
     */
    public static function filterOptions(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $form): array => [$form->storedName() => ucfirst($form->storedName())])
            ->put('destination enquiry', 'Trip / destination enquiry (older)')
            ->all();
    }
}
