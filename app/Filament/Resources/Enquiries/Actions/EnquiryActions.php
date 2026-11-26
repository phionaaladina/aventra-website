<?php

namespace App\Filament\Resources\Enquiries\Actions;

use App\Cms\EnquiryEmails;
use App\Mail\EnquiryReplyMail;
use App\Models\Enquiry;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Ways to answer an enquiry from the admin: an email written in a pop-up (sent to the enquirer and kept with
 * the enquiry), or a WhatsApp chat with their number. Used on the enquiry page, the list and the dashboard.
 */
class EnquiryActions
{
    public static function replyByEmail(): Action
    {
        return Action::make('replyByEmail')
            ->label('Reply by email')
            ->icon(Heroicon::OutlinedPaperAirplane)
            ->color('primary')
            ->visible(fn (Enquiry $record): bool => filled($record->email))
            ->modalHeading(fn (Enquiry $record): string => "Reply to {$record->full_name}")
            ->modalDescription(fn (Enquiry $record): string => "Sent to {$record->email}. Their answer will come back to the office email.")
            ->modalIcon(Heroicon::OutlinedPaperAirplane)
            ->modalSubmitActionLabel('Send reply')
            ->modalWidth('2xl')
            ->fillForm(fn (Enquiry $record): array => [
                'subject' => 'Your '.($record->programme_interest ?: 'enquiry').' enquiry with Aventra',
                'body' => self::draft($record),
            ])
            ->schema([
                TextInput::make('subject')
                    ->label('Subject')
                    ->required()
                    ->maxLength(200),
                Textarea::make('body')
                    ->label('Message')
                    ->helperText('Their original enquiry is added underneath your message automatically.')
                    ->required()
                    ->rows(12)
                    ->maxLength(10000),
            ])
            ->action(function (array $data, Enquiry $record, Action $action): void {
                try {
                    Mail::to($record->email, $record->full_name)
                        ->send(new EnquiryReplyMail($record, $data['subject'], $data['body']));
                } catch (Throwable $exception) {
                    report($exception);

                    Notification::make()
                        ->title('The reply could not be sent')
                        ->body('Please check the email settings and try again, or reply from your own email.')
                        ->danger()
                        ->send();

                    $action->halt();
                }

                $record->replies()->create([
                    'user_id' => auth()->id(),
                    'subject' => $data['subject'],
                    'body' => $data['body'],
                ]);

                Notification::make()
                    ->title("Reply sent to {$record->full_name}")
                    ->success()
                    ->send();
            });
    }

    public static function whatsapp(): Action
    {
        return Action::make('whatsapp')
            ->label('WhatsApp')
            ->icon(Heroicon::OutlinedChatBubbleOvalLeft)
            ->color('success')
            ->visible(fn (Enquiry $record): bool => $record->whatsappNumber() !== null)
            ->url(fn (Enquiry $record): string => 'https://wa.me/'.$record->whatsappNumber().'?text='.rawurlencode("Hello {$record->firstName()}, thank you for your enquiry with Aventra."), shouldOpenInNewTab: true);
    }

    /**
     * The starting text of a reply: greeting, a thank-you line, space to write, and the signature.
     */
    private static function draft(Enquiry $record): string
    {
        $about = $record->programme_interest ? " about {$record->programme_interest}" : '';

        return collect([
            "Dear {$record->firstName()},",
            '',
            "Thank you for your enquiry{$about}.",
            '',
            '',
            '',
            EnquiryEmails::signature(),
        ])->implode("\n");
    }
}
