<?php

namespace App\Cms;

/**
 * The enquiry pop-up forms a button can open (see partials/enquiry-modals and app.js).
 */
class Enquiries
{
    /**
     * @return array<string, string>
     */
    public static function forms(): array
    {
        return [
            'flight' => 'Air ticket form',
            'visa' => 'Visa form',
            'hotel' => 'Hotel form',
            'transfer' => 'Airport transfer form',
            'trip' => 'Trip quote form',
            'study' => 'Study abroad form',
            'general' => 'General enquiry form',
        ];
    }
}
