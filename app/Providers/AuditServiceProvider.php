<?php

namespace App\Providers;

use App\Models\AuditLog;
use App\Models\Enquiry;
use App\Models\EnquiryReply;
use App\Models\Page;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\PasswordResetLinkSent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\Mime\Address;
use Throwable;

/**
 * Fills the audit log (Admin → Audit log, and "Recent activity" on the dashboard): sign-ins and failed sign-ins,
 * password resets, edits to website content, enquiries and staff accounts, and every email the site sends.
 * Writing an entry never stops the action itself: if it fails, the error is only reported.
 */
class AuditServiceProvider extends ServiceProvider
{
    /**
     * User fields whose change is worth noting (anything else, like the "remember me" token, is ignored).
     *
     * @var array<string, string>
     */
    private const STAFF_FIELDS = [
        'name' => 'name',
        'email' => 'email',
        'password' => 'password',
        'has_email_authentication' => 'sign-in code',
    ];

    public function boot(): void
    {
        $this->recordSignIns();
        $this->recordEmails();
        $this->recordContentChanges();
        $this->recordEnquiries();
        $this->recordStaffAccounts();
    }

    private function recordSignIns(): void
    {
        Event::listen(Login::class, function (Login $event): void {
            $this->audit('signed_in', 'Signed in to the admin', $event->user instanceof User ? $event->user : null, user: $event->user instanceof User ? $event->user : null);
        });

        Event::listen(Logout::class, function (Logout $event): void {
            $this->audit('signed_out', 'Signed out of the admin', user: $event->user instanceof User ? $event->user : null);
        });

        Event::listen(Failed::class, function (Failed $event): void {
            $email = (string) ($event->credentials['email'] ?? '');
            $this->audit('sign_in_failed', "Failed sign-in attempt for {$email}", properties: ['email' => $email]);
        });

        Event::listen(PasswordResetLinkSent::class, function (PasswordResetLinkSent $event): void {
            $this->audit('password_reset_requested', "Password reset link requested for {$event->user->getEmailForPasswordReset()}", $event->user instanceof Model ? $event->user : null);
        });

        Event::listen(PasswordReset::class, function (PasswordReset $event): void {
            $user = $event->user instanceof User ? $event->user : null;
            $this->audit('password_reset', 'Chose a new password using a reset link', $user, user: $user);
        });
    }

    /**
     * Every email that leaves the site: who it went to and its subject (never its contents, which can hold sign-in codes).
     */
    private function recordEmails(): void
    {
        Event::listen(MessageSent::class, function (MessageSent $event): void {
            $recipients = collect($event->message->getTo())->map(fn (Address $address): string => $address->getAddress())->implode(', ');
            $subject = (string) $event->message->getSubject();

            $this->audit('email_sent', "Email to {$recipients}: {$subject}", properties: ['to' => $recipients, 'subject' => $subject]);
        });
    }

    private function recordContentChanges(): void
    {
        Page::saved(function (Page $page): void {
            if (! $page->wasChanged(['content', 'meta_title', 'meta_description']) && ! ($page->wasRecentlyCreated && filled($page->content))) {
                return;
            }

            $before = (array) ($page->getOriginal('content') ?? []);
            $after = (array) ($page->content ?? []);
            $labels = rescue(fn (): array => $page->blueprint()->sectionLabels(), [], report: false);
            $changedSections = collect(array_unique([...array_keys($before), ...array_keys($after)]))
                ->filter(fn (string $key): bool => ($before[$key] ?? null) != ($after[$key] ?? null))
                ->map(fn (string $key): string => $labels[$key] ?? $key)
                ->values();

            if ($page->wasChanged(['meta_title', 'meta_description'])) {
                $changedSections->push('search engine title / description');
            }

            $pageName = rescue(fn (): string => $page->blueprint()->name(), $page->slug, report: false);
            $description = "Edited {$pageName}".($changedSections->isNotEmpty() ? ': '.$changedSections->implode(', ') : '');

            $this->audit('content_edited', $description, $page, ['sections' => $changedSections->all()]);
        });
    }

    private function recordEnquiries(): void
    {
        Enquiry::created(function (Enquiry $enquiry): void {
            $this->audit('enquiry_received', "New {$enquiry->form_type} enquiry from {$enquiry->full_name}", $enquiry);
        });

        Enquiry::updated(function (Enquiry $enquiry): void {
            $fields = array_keys(array_diff_key($enquiry->getChanges(), ['updated_at' => true]));

            if ($fields !== []) {
                $this->audit('enquiry_edited', "Edited the enquiry from {$enquiry->full_name}", $enquiry, ['fields' => $fields]);
            }
        });

        Enquiry::deleted(function (Enquiry $enquiry): void {
            $this->audit('enquiry_deleted', "Deleted the enquiry from {$enquiry->full_name}", $enquiry);
        });

        EnquiryReply::created(function (EnquiryReply $reply): void {
            $this->audit('enquiry_replied', "Replied to {$reply->enquiry?->full_name}: {$reply->subject}", $reply->enquiry);
        });
    }

    private function recordStaffAccounts(): void
    {
        User::created(function (User $user): void {
            $this->audit('staff_added', "Added the staff account for {$user->name} ({$user->email})", $user);
        });

        User::updated(function (User $user): void {
            $changed = collect(self::STAFF_FIELDS)->filter(fn (string $label, string $field): bool => $user->wasChanged($field));

            if ($changed->isEmpty()) {
                return;
            }

            $what = $changed->map(fn (string $label, string $field): string => $field === 'has_email_authentication'
                ? ($user->has_email_authentication ? 'turned the sign-in code on' : 'turned the sign-in code off')
                : "changed the {$label}")->implode(', ');

            $this->audit('staff_edited', "Staff account {$user->name}: {$what}", $user, ['fields' => $changed->keys()->all()]);
        });

        User::deleted(function (User $user): void {
            $this->audit('staff_deleted', "Deleted the staff account for {$user->name} ({$user->email})", $user);
        });
    }

    /**
     * @param  array<string, mixed>  $properties
     */
    private function audit(string $event, string $description, ?Model $subject = null, array $properties = [], ?User $user = null): void
    {
        try {
            AuditLog::record($event, $description, $subject, $properties, $user);
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
