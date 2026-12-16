<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const LONG = 'Explore paid hospitality internship opportunities in France, Hong Kong, Thailand and other seasonal destinations. Gain international work experience, develop your professional skills and discover opportunities to grow in the hospitality industry. Select a programme to learn more about its requirements, benefits and application process.';

    private const ORIGINAL = 'Explore paid hospitality internships in France, Hong Kong and Thailand, as well as other seasonal opportunities. Open a programme to see its details and apply online.';

    private const SHORT = 'Gain paid work experience in France, Hong Kong, Thailand and beyond. Choose a programme to see its requirements and apply.';

    /**
     * Shorten the text above the programmes on the Paid Hospitality Internships page to two lines.
     */
    public function up(): void
    {
        $this->replace([self::LONG, self::ORIGINAL], self::SHORT);
    }

    /**
     * Put the longer text back.
     */
    public function down(): void
    {
        $this->replace([self::SHORT], self::LONG);
    }

    /**
     * Only a text that has not been rewritten since changes.
     *
     * @param  list<string>  $from
     */
    private function replace(array $from, string $to): void
    {
        $page = Page::query()->where('slug', 'internships')->first();
        $content = $page?->content;

        if (! is_array($content) || ! in_array(trim((string) ($content['intro']['intro'] ?? '')), $from, true)) {
            return;
        }

        $content['intro']['intro'] = $to;
        $page->content = $content;
        $page->save();
    }
};
