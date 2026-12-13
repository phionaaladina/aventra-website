<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Switch a logo already saved in Site-wide settings to the new logo. Sites that never saved
     * one already show it, because it is the default.
     */
    public function up(): void
    {
        $this->setSavedLogo('images/aventra-logo.png');
    }

    /**
     * Put the previous logo back.
     */
    public function down(): void
    {
        $this->setSavedLogo('images/logo-header-transparent.png');
    }

    private function setSavedLogo(string $path): void
    {
        $site = Page::query()->where('slug', Page::SITE)->first();
        $content = $site?->content;

        if (! is_array($content) || ! isset($content['brand']['logo'])) {
            return;
        }

        $content['brand']['logo'] = $path;
        $site->content = $content;
        $site->save();
    }
};
