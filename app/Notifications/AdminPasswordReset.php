<?php

namespace App\Notifications;

use Filament\Auth\Notifications\ResetPassword;

/**
 * The admin "Forgot password?" email, sent straight away. Filament's own version waits in the queue, and the
 * hosting runs no queue worker, so it would never leave the site (the enquiry emails are sent straight away too).
 */
class AdminPasswordReset extends ResetPassword
{
    public function __construct(string $token)
    {
        parent::__construct($token);

        $this->onConnection('sync');
    }
}
