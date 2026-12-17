<?php

namespace Tests\Feature;

use App\Filament\Pages\EditSection;
use App\Models\Page;
use App\Models\PageVersion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PageVersionsTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    private function changeTitle(string $title): void
    {
        Livewire::test(EditSection::class, ['page' => 'about', 'section' => 'how'])
            ->fillForm(['content.how.title' => $title])
            ->call('save')
            ->assertHasNoFormErrors();
    }

    private function title(): string
    {
        return Page::query()->where('slug', 'about')->first()->section('how')['title'];
    }

    public function test_an_earlier_version_can_be_put_back_and_that_can_be_undone(): void
    {
        $this->changeTitle('First wording');
        $this->changeTitle('Mistake');

        $version = PageVersion::query()->where('section', 'how')->latest('id')->first();
        $this->assertTrue($version->user->is($this->user));

        Livewire::test(EditSection::class, ['page' => 'about', 'section' => 'how'])
            ->callAction('earlierVersions', ['version' => $version->id])
            ->assertHasNoActionErrors();

        $this->assertSame('First wording', $this->title());
        $this->assertSame('Mistake', PageVersion::query()->latest('id')->first()->content['title']);
    }

    public function test_the_original_content_can_be_put_back_without_touching_other_sections(): void
    {
        Page::factory()->slug('about')->create(['content' => ['values' => ['title' => 'Kept']]]);
        $this->changeTitle('Changed');

        Livewire::test(EditSection::class, ['page' => 'about', 'section' => 'how'])
            ->callAction('earlierVersions', ['version' => 'original'])
            ->assertHasNoActionErrors();

        $this->assertSame('How We Work', $this->title());
        $this->assertSame('Kept', Page::query()->where('slug', 'about')->first()->section('values')['title']);
    }

    public function test_a_version_of_another_section_cannot_be_put_back_here(): void
    {
        $this->changeTitle('Changed');

        Livewire::test(EditSection::class, ['page' => 'about', 'section' => 'values'])
            ->callAction('earlierVersions', ['version' => PageVersion::query()->value('id')])
            ->assertHasActionErrors(['version']);
    }

    public function test_the_google_title_can_be_put_back(): void
    {
        $page = Page::factory()->slug('about')->create(['meta_title' => 'Old title']);
        $page->update(['meta_title' => 'New title']);

        Livewire::test(EditSection::class, ['page' => 'about', 'section' => EditSection::SEO])
            ->callAction('earlierVersions', ['version' => PageVersion::query()->where('section', 'seo')->value('id')])
            ->assertHasNoActionErrors();

        $this->assertSame('Old title', $page->fresh()->meta_title);
    }

    public function test_only_the_newest_versions_are_kept(): void
    {
        $page = Page::factory()->slug('about')->create();

        foreach (range(1, PageVersion::KEEP + 3) as $number) {
            $page->update(['content' => ['how' => ['title' => "Wording {$number}"]]]);
        }

        $versions = PageVersion::query()->where('section', 'how')->orderBy('id')->get();
        $this->assertCount(PageVersion::KEEP, $versions);
        $this->assertSame('Wording 3', $versions->first()->content['title']);
    }
}
