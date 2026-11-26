<?php

namespace Tests\Feature;

use App\Filament\Resources\Enquiries\Pages\ViewEnquiry;
use App\Mail\EnquiryReplyMail;
use App\Models\Enquiry;
use App\Models\Page;
use App\Models\User;
use App\Notifications\NewEnquiryReceived;
use Filament\Notifications\DatabaseNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Testing\TestResponse;
use Livewire\Livewire;
use Tests\TestCase;

class EnquiryNotificationsAndRepliesTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_enquiry_is_emailed_to_the_office_and_added_to_each_admins_notification_bell(): void
    {
        Notification::fake();
        $admin = User::factory()->create();

        $this->postEnquiry()->assertCreated();

        Notification::assertSentOnDemand(
            NewEnquiryReceived::class,
            fn (NewEnquiryReceived $notification, array $channels, AnonymousNotifiable $notifiable): bool => $notifiable->routes['mail'] === ['info@aventraug.com']
                && $notification->enquiry->full_name === 'Jane Traveller',
        );
        Notification::assertSentTo(
            $admin,
            DatabaseNotification::class,
            fn (DatabaseNotification $notification): bool => $notification->data['title'] === 'New enquiry from Jane Traveller',
        );
    }

    public function test_enquiry_email_goes_to_every_address_set_in_site_wide_settings(): void
    {
        Notification::fake();
        Page::factory()->slug('site')->create(['content' => ['enquiry_emails' => ['notify_emails' => 'bookings@aventraug.com, director@aventraug.com']]]);

        $this->postEnquiry()->assertCreated();

        Notification::assertSentOnDemand(
            NewEnquiryReceived::class,
            fn (NewEnquiryReceived $notification, array $channels, AnonymousNotifiable $notifiable): bool => $notifiable->routes['mail'] === ['bookings@aventraug.com', 'director@aventraug.com'],
        );
    }

    public function test_office_email_lets_staff_reply_straight_to_the_enquirer(): void
    {
        $enquiry = Enquiry::factory()->create(['full_name' => 'Jane Traveller', 'email' => 'jane@example.com']);

        $mail = (new NewEnquiryReceived($enquiry))->toMail(new AnonymousNotifiable);

        $this->assertSame([['jane@example.com', 'Jane Traveller']], $mail->replyTo);
        $this->assertStringContainsString('Jane Traveller', $mail->subject);
    }

    public function test_admin_replies_by_email_and_the_reply_is_kept_with_the_enquiry(): void
    {
        Mail::fake();
        $admin = User::factory()->create(['name' => 'Grace Admin']);
        $this->actingAs($admin);
        $enquiry = Enquiry::factory()->create(['full_name' => 'Jane Traveller', 'email' => 'jane@example.com', 'programme_interest' => 'Safaris']);

        Livewire::test(ViewEnquiry::class, ['record' => $enquiry->getRouteKey()])
            ->mountAction('replyByEmail')
            ->assertActionDataSet(['subject' => 'Your Safaris enquiry with Aventra'])
            ->setActionData(['subject' => 'Your gorilla trek', 'body' => "Dear Jane,\n\nPermits are available in March."])
            ->callMountedAction()
            ->assertHasNoActionErrors();

        Mail::assertSent(EnquiryReplyMail::class, fn (EnquiryReplyMail $mail): bool => $mail->hasTo('jane@example.com')
            && $mail->hasReplyTo('info@aventraug.com')
            && $mail->replySubject === 'Your gorilla trek');
        $this->assertDatabaseHas('enquiry_replies', [
            'enquiry_id' => $enquiry->id,
            'user_id' => $admin->id,
            'subject' => 'Your gorilla trek',
        ]);
    }

    public function test_reply_by_email_is_hidden_when_the_enquirer_left_only_a_phone_number(): void
    {
        $this->actingAs(User::factory()->create());
        $enquiry = Enquiry::factory()->withoutEmail()->create(['phone' => '0786 306 670']);

        Livewire::test(ViewEnquiry::class, ['record' => $enquiry->getRouteKey()])
            ->assertActionHidden('replyByEmail')
            ->assertActionVisible('whatsapp');
        $this->assertSame('256786306670', $enquiry->whatsappNumber());
    }

    private function postEnquiry(): TestResponse
    {
        return $this->postJson(route('enquiries.store'), [
            'form_type' => 'general',
            'interest' => 'Safaris',
            'message' => 'Can you plan a gorilla trek?',
            'full_name' => 'Jane Traveller',
            'email' => 'jane@example.com',
        ]);
    }
}
