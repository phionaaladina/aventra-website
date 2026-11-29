<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class EnquiryFormsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * What each enquiry pop-up sends, with the stored form name and a detail line expected in the saved message.
     *
     * @return array<string, array{array<string, string>, string, string}>
     */
    public static function enquiryForms(): array
    {
        return [
            'flight' => [['form_type' => 'flight', 'interest' => 'Air Ticketing', 'trip_type' => 'Return', 'origin' => 'Entebbe (EBB), Uganda', 'destination' => 'London (LHR), United Kingdom', 'departure' => '2027-03-01', 'return_date' => '2027-03-20', 'adults' => '2', 'children' => '1', 'infants' => '0', 'travel_class' => 'Economy'], 'flight enquiry', 'Flying to: London (LHR), United Kingdom'],
            'one-way flight' => [['form_type' => 'flight', 'interest' => 'Air Ticketing', 'trip_type' => 'One way', 'origin' => 'Entebbe (EBB), Uganda', 'destination' => 'Dubai (DXB), United Arab Emirates', 'departure' => '2027-03-01', 'adults' => '1', 'travel_class' => 'Business'], 'flight enquiry', 'Trip type: One way'],
            'visa' => [['form_type' => 'visa', 'interest' => 'Visa Application Assistance', 'destination' => 'Canada', 'nationality' => 'Uganda', 'visa_type' => 'Student', 'applicants' => '1'], 'visa enquiry', 'Visa type: Student'],
            'study' => [['form_type' => 'study', 'interest' => 'Study Abroad', 'destination' => 'China', 'study_level' => 'Masters', 'course' => 'Nursing', 'intake' => 'September', 'funding' => 'Scholarship'], 'study abroad enquiry', 'Course: Nursing'],
            'trip' => [['form_type' => 'trip', 'interest' => 'Safaris', 'kind' => 'Safari', 'destination' => 'Bwindi Gorilla Trek', 'departure' => '2027-03-01', 'return_date' => '2027-03-05', 'adults' => '2', 'children' => '0', 'rooms' => '1', 'trip_type' => 'Honeymoon', 'accommodation' => 'Luxury'], 'trip / destination enquiry', 'Destination: Bwindi Gorilla Trek'],
            'hotel' => [['form_type' => 'hotel', 'interest' => 'Hotel Bookings & Accommodation', 'destination' => 'Nairobi', 'check_in' => '2027-03-01', 'check_out' => '2027-03-04', 'adults' => '2', 'rooms' => '1', 'hotel_rating' => '4 star', 'airport_transfer' => 'Yes, please'], 'hotel enquiry', 'Check-out: 2027-03-04'],
            'transfer' => [['form_type' => 'transfer', 'interest' => 'Airport Transfers', 'transfer_type' => 'Airport pick-up', 'airport' => 'Entebbe (EBB), Uganda', 'address' => 'Kampala Serena Hotel', 'departure' => '2027-03-01', 'transfer_time' => '14:30', 'adults' => '3', 'bags' => '4'], 'airport transfer enquiry', 'Pick-up / drop-off address: Kampala Serena Hotel'],
            'general pop-up' => [['form_type' => 'general', 'interest' => 'IELTS', 'destination' => '', 'message' => 'When is the next IELTS class?'], 'general enquiry', 'When is the next IELTS class?'],
        ];
    }

    /**
     * @param  array<string, string>  $fields
     */
    #[DataProvider('enquiryForms')]
    public function test_each_enquiry_form_is_saved_for_the_admin(array $fields, string $storedName, string $expectedLine): void
    {
        $this->postJson(route('enquiries.store'), $fields + [
            'full_name' => 'Jane Traveller',
            'phone' => '+256 700 000 000',
            'email' => '',
        ])->assertCreated();

        $this->assertDatabaseHas('enquiries', [
            'form_type' => $storedName,
            'full_name' => 'Jane Traveller',
            'phone' => '+256 700 000 000',
            'programme_interest' => $fields['interest'],
        ]);
        $this->assertStringContainsString($expectedLine, Enquiry::sole()->message);
    }

    public function test_flight_enquiry_needs_a_destination_and_a_return_date_on_or_after_departure(): void
    {
        $this->postJson(route('enquiries.store'), [
            'form_type' => 'flight',
            'full_name' => 'Jane Traveller',
            'email' => 'jane@example.com',
            'origin' => 'Entebbe (EBB), Uganda',
            'departure' => '2027-03-10',
            'return_date' => '2027-03-01',
        ])->assertUnprocessable()->assertJsonValidationErrors(['destination', 'return_date']);

        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_unknown_form_type_is_rejected(): void
    {
        $this->postJson(route('enquiries.store'), [
            'form_type' => 'spam',
            'full_name' => 'Jane Traveller',
            'email' => 'jane@example.com',
            'message' => 'Hello',
        ])->assertUnprocessable()->assertJsonValidationErrors('form_type');
    }
}
