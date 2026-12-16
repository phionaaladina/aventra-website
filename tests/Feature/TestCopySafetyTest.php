<?php

namespace Tests\Feature;

use App\Mail\EnquiryReplyMail;
use App\Models\Enquiry;
use App\Providers\AppServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\SentMessage;
use Tests\TestCase;

class TestCopySafetyTest extends TestCase
{
    use RefreshDatabase;

    public function test_test_copy_sends_every_email_only_to_the_test_address_marked_test(): void
    {
        config(['mail.default' => 'array', 'mail.test_recipient' => 'tester@example.com']);
        $this->app->getProvider(AppServiceProvider::class)->keepTestCopyEmailsAway();

        $enquiry = Enquiry::factory()->create(['email' => 'real.client@example.com']);
        Mail::to($enquiry->email)->send(new EnquiryReplyMail($enquiry, 'Your safari', 'Dear client'));

        $sent = $this->sentMessages();
        $this->assertCount(1, $sent);
        $this->assertSame(['tester@example.com'], array_map(fn ($address) => $address->getAddress(), $sent[0]->getOriginalMessage()->getTo()));
        $this->assertSame('[TEST] Your safari', $sent[0]->getOriginalMessage()->getSubject());
    }

    public function test_test_copy_without_a_test_address_only_logs_emails(): void
    {
        config(['mail.default' => 'smtp', 'mail.test_recipient' => null]);

        $this->app->getProvider(AppServiceProvider::class)->keepTestCopyEmailsAway();

        $this->assertSame('log', config('mail.default'));
    }

    public function test_test_copy_looks_like_the_live_site_but_is_kept_out_of_google(): void
    {
        $this->app['env'] = 'staging';
        $this->get(route('home'))->assertDontSee('TEST SITE')->assertSee('noindex, nofollow', false);

        $this->app['env'] = 'production';
        $this->get(route('home'))->assertDontSee('noindex, nofollow', false);
    }

    /**
     * @return list<SentMessage>
     */
    private function sentMessages(): array
    {
        return Mail::mailer('array')->getSymfonyTransport()->messages()->all();
    }
}
