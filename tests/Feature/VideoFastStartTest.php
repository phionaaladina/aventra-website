<?php

namespace Tests\Feature;

use App\Cms\VideoFastStart;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class VideoFastStartTest extends TestCase
{
    private string $directory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->directory = storage_path('framework/testing/videos-'.uniqid());
        File::ensureDirectoryExists($this->directory);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->directory);

        parent::tearDown();
    }

    public function test_index_saved_at_the_end_is_moved_to_the_front_with_chunk_positions_corrected(): void
    {
        $path = $this->directory.'/phone.mp4';
        [$bytes, $chunkPositions] = $this->mp4WithIndexAtEnd();
        file_put_contents($path, $bytes);

        $this->assertTrue(VideoFastStart::needsFix($path));
        $this->assertTrue(VideoFastStart::apply($path));
        $this->assertFalse(VideoFastStart::needsFix($path));

        $fixed = file_get_contents($path);
        $this->assertSame(strlen($bytes), strlen($fixed));
        $this->assertSame('ftyp', substr($fixed, 4, 4));
        $moovOffset = unpack('N', substr($fixed, 0, 4))[1];
        $this->assertSame('moov', substr($fixed, $moovOffset + 4, 4));

        // Each chunk position in the moved index still points at the same video bytes
        $tableStart = strpos($fixed, 'stco') + 12;
        foreach ($chunkPositions as $i => [$oldPosition, $chunkBytes]) {
            $newPosition = unpack('N', substr($fixed, $tableStart + $i * 4, 4))[1];
            $this->assertSame($chunkBytes, substr($fixed, $newPosition, strlen($chunkBytes)));
            $this->assertSame(substr($bytes, $oldPosition, strlen($chunkBytes)), $chunkBytes);
        }
    }

    public function test_video_that_already_starts_straight_away_is_left_untouched(): void
    {
        $path = $this->directory.'/web.mp4';
        $bytes = $this->box('ftyp', 'isom').$this->box('moov', '').$this->box('mdat', 'data');
        file_put_contents($path, $bytes);

        $this->assertFalse(VideoFastStart::apply($path));
        $this->assertSame($bytes, file_get_contents($path));
    }

    public function test_command_fixes_every_video_in_the_folder(): void
    {
        file_put_contents($this->directory.'/phone.mp4', $this->mp4WithIndexAtEnd()[0]);

        $this->artisan('videos:optimise', ['directory' => $this->directory])
            ->expectsOutputToContain('1 video(s) now start straight away.')
            ->assertSuccessful();

        $this->assertFalse(VideoFastStart::needsFix($this->directory.'/phone.mp4'));
    }

    /**
     * @return array{0: string, 1: list<array{0: int, 1: string}>}
     */
    private function mp4WithIndexAtEnd(): array
    {
        $ftyp = $this->box('ftyp', 'isom0000');
        $mdat = $this->box('mdat', 'CHUNK-ONE|CHUNK-TWO');
        $mdatDataStart = strlen($ftyp) + 8;
        $chunkPositions = [[$mdatDataStart, 'CHUNK-ONE'], [$mdatDataStart + 10, 'CHUNK-TWO']];

        $stco = $this->box('stco', pack('NN', 0, 2).pack('NN', $chunkPositions[0][0], $chunkPositions[1][0]));
        $moov = $this->box('moov', $this->box('trak', $this->box('mdia', $this->box('minf', $this->box('stbl', $stco)))));

        return [$ftyp.$mdat.$moov, $chunkPositions];
    }

    private function box(string $type, string $payload): string
    {
        return pack('N', 8 + strlen($payload)).$type.$payload;
    }
}
