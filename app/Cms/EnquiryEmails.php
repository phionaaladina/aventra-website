<?php

namespace App\Cms;

use App\Models\Page;

/**
 * The "Enquiry emails" settings (Site-wide settings): who hears about new enquiries, and the signature on replies.
 */
class EnquiryEmails
{
    /**
     * Addresses that get an email for every new enquiry.
     *
     * @return list<string>
     */
    public static function recipients(): array
    {
        return self::split((string) (self::settings()['notify_emails'] ?? ''));
    }

    /**
     * The signature added to the end of replies sent from the admin.
     */
    public static function signature(): string
    {
        return trim((string) (self::settings()['reply_signature'] ?? ''));
    }

    /**
     * "a@x.com, b@y.com" → ['a@x.com', 'b@y.com'] (blank entries dropped).
     *
     * @return list<string>
     */
    public static function split(string $addresses): array
    {
        return collect(explode(',', $addresses))
            ->map(fn (string $address): string => trim($address))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private static function settings(): array
    {
        return Page::site()->section('enquiry_emails');
    }
}
