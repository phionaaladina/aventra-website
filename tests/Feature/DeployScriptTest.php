<?php

namespace Tests\Feature;

use Illuminate\Contracts\Process\ProcessResult;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Process;
use Tests\TestCase;
use ZipArchive;

/**
 * Runs public/deploy.php against a throwaway copy of a site, with a stand-in for Laravel
 * that records which Artisan commands the script asks for.
 */
class DeployScriptTest extends TestCase
{
    private string $sitePath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->sitePath = sys_get_temp_dir().'/deploy-script-test-'.uniqid();
        $files = new Filesystem;

        $files->ensureDirectoryExists($this->sitePath.'/public');
        $files->ensureDirectoryExists($this->sitePath.'/storage/app');
        $files->ensureDirectoryExists($this->sitePath.'/bootstrap/cache');
        $files->ensureDirectoryExists($this->sitePath.'/vendor');

        $script = str_replace(
            "'1684aff157f9df44d9b7e4bb00966070d5927d202a0bae634b45ced3be93d896'",
            "'".hash('sha256', 'correct-token')."'",
            file_get_contents(base_path('public/deploy.php')),
        );
        $files->put($this->sitePath.'/public/deploy.php', $script);

        $files->put($this->sitePath.'/vendor/autoload.php', '<?php');
        $files->put($this->sitePath.'/bootstrap/app.php', <<<'PHP'
            <?php

            return new class
            {
                public function make(string $abstract): object
                {
                    return new class
                    {
                        public function bootstrap(): void {}

                        public function call(string $command, array $arguments): int
                        {
                            file_put_contents(dirname(__DIR__).'/commands.log', $command."\n", FILE_APPEND);

                            return $command === (getenv('FAIL_COMMAND') ?: null) ? 1 : 0;
                        }

                        public function output(): string
                        {
                            return 'done';
                        }
                    };
                }
            };
            PHP);
    }

    protected function tearDown(): void
    {
        (new Filesystem)->deleteDirectory($this->sitePath);

        parent::tearDown();
    }

    public function test_it_installs_the_release_and_runs_migrations_and_caches(): void
    {
        file_put_contents($this->sitePath.'/bootstrap/cache/routes-v7.php', '<?php return [];');
        file_put_contents($this->sitePath.'/.env', 'APP_KEY=keep-me');
        $this->makeRelease(['app/NewFile.php' => '<?php // new', 'public/build/app.css' => 'body{}']);

        $result = $this->runScript('correct-token');

        $this->assertTrue($result->successful(), $result->output().$result->errorOutput());
        $this->assertSame(true, json_decode($result->output(), true)['ok']);
        $this->assertFileExists($this->sitePath.'/app/NewFile.php');
        $this->assertFileExists($this->sitePath.'/public/build/app.css');
        $this->assertFileDoesNotExist($this->sitePath.'/storage/app/release.zip');
        $this->assertFileDoesNotExist($this->sitePath.'/bootstrap/cache/routes-v7.php');
        $this->assertSame('APP_KEY=keep-me', file_get_contents($this->sitePath.'/.env'));
        $this->assertSame("migrate\noptimize:clear\noptimize\n", file_get_contents($this->sitePath.'/commands.log'));
    }

    public function test_it_still_runs_migrations_when_there_is_no_release(): void
    {
        $result = $this->runScript('correct-token');

        $this->assertTrue($result->successful(), $result->output().$result->errorOutput());
        $this->assertSame("migrate\noptimize:clear\noptimize\n", file_get_contents($this->sitePath.'/commands.log'));
    }

    public function test_it_reports_which_command_failed_and_stops(): void
    {
        $result = $this->runScript('correct-token', ['FAIL_COMMAND' => 'migrate']);
        $response = json_decode($result->output(), true);

        $this->assertFalse($response['ok']);
        $this->assertSame('migrate', $response['failed']);
        $this->assertSame("migrate\n", file_get_contents($this->sitePath.'/commands.log'));
    }

    public function test_it_does_nothing_with_a_wrong_or_missing_token(): void
    {
        $this->makeRelease(['app/NewFile.php' => '<?php // new']);

        foreach (['wrong-token', ''] as $token) {
            $result = $this->runScript($token);

            $this->assertSame('', $result->output());
        }

        $this->assertFileDoesNotExist($this->sitePath.'/app/NewFile.php');
        $this->assertFileExists($this->sitePath.'/storage/app/release.zip');
        $this->assertFileDoesNotExist($this->sitePath.'/commands.log');
    }

    /**
     * @param  array<string, string>  $files
     */
    private function makeRelease(array $files): void
    {
        $zip = new ZipArchive;
        $zip->open($this->sitePath.'/storage/app/release.zip', ZipArchive::CREATE);

        foreach ($files as $path => $contents) {
            $zip->addFromString($path, $contents);
        }

        $zip->close();
    }

    /**
     * @param  array<string, string>  $environment
     */
    private function runScript(string $token, array $environment = []): ProcessResult
    {
        return Process::env(['HTTP_X_DEPLOY_TOKEN' => $token, ...$environment])
            ->run([PHP_BINARY, $this->sitePath.'/public/deploy.php']);
    }
}
