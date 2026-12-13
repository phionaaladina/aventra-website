<?php

namespace App\Notifications;

use Filament\Auth\MultiFactor\Email\Notifications\VerifyEmailAuthentication;

/**
 * The email with the sign-in code, sent straight away. Filament's own version waits in the queue, and the hosting
 * runs no queue worker, so the code would never arrive (see AdminPasswordReset for the same fix).
 */
class AdminSignInCode extends VerifyEmailAuthentication
{
    public function __construct(string $code, int $codeExpiryMinutes)
    {
        parent::__construct($code, $codeExpiryMinutes);

        $this->onConnection('sync');
    }
}
