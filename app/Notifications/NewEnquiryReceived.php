<?php

namespace App\Notifications;

use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Models\Enquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Emails the office about a new website enquiry (addresses set in Site-wide settings → Enquiry emails).
 * Replying to the email goes straight to the enquirer when they gave an email address.
 */
class NewEnquiryReceived extends Notification
{
    use Queueable;

    public function __construct(public Enquiry $enquiry) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject('New '.$this->enquiry->form_type.' from '.$this->enquiry->full_name)
            ->markdown('mail.enquiries.received', [
                'enquiry' => $this->enquiry,
                'adminUrl' => EnquiryResource::getUrl('view', ['record' => $this->enquiry], panel: 'admin'),
            ]);

        if (filled($this->enquiry->email)) {
            $message->replyTo($this->enquiry->email, $this->enquiry->full_name);
        }

        return $message;
    }
}
