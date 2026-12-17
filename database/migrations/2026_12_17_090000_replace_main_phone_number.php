<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const OLD_NUMBER = '+256 786 306 670';

    private const NEW_NUMBER = '+256 732 971247';

    private const LANDLINE = '+256 393 003 090';

    /**
     * Make +256 732 971247 the main phone number and leave the landline on its own as the second one. The FAQ answer
     * and the signature on email replies quote the main number, so they change with it.
     */
    public function up(): void
    {
        $this->editContent(Page::SITE, function (array $content): array {
            if ($this->digits($content['contact']['phone'] ?? null) === $this->digits(self::OLD_NUMBER)) {
                $content['contact']['phone'] = self::NEW_NUMBER;
            }

            if ($this->digits($content['contact']['phone_2'] ?? null) === $this->digits(self::LANDLINE.self::NEW_NUMBER)) {
                $content['contact']['phone_2'] = self::LANDLINE;
            }

            if (is_string($content['enquiry_emails']['reply_signature'] ?? null)) {
                $content['enquiry_emails']['reply_signature'] = str_replace(self::OLD_NUMBER, self::NEW_NUMBER, $content['enquiry_emails']['reply_signature']);
            }

            return $content;
        });

        $this->editContent('faqs', function (array $content): array {
            foreach ($content['faqs']['items'] ?? [] as $key => $item) {
                if (is_string($item['answer'] ?? null)) {
                    $content['faqs']['items'][$key]['answer'] = str_replace('call '.self::OLD_NUMBER.', or WhatsApp +256 732 971 247.', 'or call or WhatsApp '.self::NEW_NUMBER.'.', $item['answer']);
                }
            }

            return $content;
        });
    }

    /**
     * The old number is no longer in use, so there is nothing to put back.
     */
    public function down(): void
    {
        //
    }

    private function digits(mixed $number): string
    {
        return preg_replace('/\D/', '', is_string($number) ? $number : '');
    }

    /**
     * @param  callable(array<string, mixed>): array<string, mixed>  $edit
     */
    private function editContent(string $slug, callable $edit): void
    {
        $page = Page::query()->where('slug', $slug)->first();

        if (is_array($page?->content)) {
            $page->content = $edit($page->content);
            $page->save();
        }
    }
};
