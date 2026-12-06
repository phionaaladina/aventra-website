<?php

use Illuminate\Contracts\Console\Kernel;

/**
 * Installs a release uploaded by the GitHub deploy workflow.
 *
 * The workflow builds the whole site into one zip, uploads it over FTP to
 * storage/app/release.zip (uploading thousands of separate files over FTP is far too slow
 * on this host), then calls this script. It unzips the release over the site, deletes the
 * zip, clears the old framework caches, runs database migrations and rebuilds the caches.
 *
 * It runs without Laravel's router on purpose: it must work even when the code on the
 * server is old or its cached routes are stale. The release zip never contains .env,
 * storage/ or the CMS upload folders, so those are never touched.
 *
 * Answers 404 unless it is a POST carrying the deploy token.
 */

/**
 * SHA-256 of the DEPLOY_TOKEN secret stored in GitHub. Only the hash lives here, so the token
 * cannot be recovered from the code. To change the token, put a new one in GitHub and its hash here.
 */
const DEPLOY_TOKEN_HASH = '1684aff157f9df44d9b7e4bb00966070d5927d202a0bae634b45ced3be93d896';

/**
 * @param  array<string, mixed>  $body
 */
function finishDeploy(int $status, array $body): never
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($body, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), "\n";

    exit;
}

$givenToken = (string) ($_SERVER['HTTP_X_DEPLOY_TOKEN'] ?? '');
$method = PHP_SAPI === 'cli' ? 'POST' : ($_SERVER['REQUEST_METHOD'] ?? '');

if ($method !== 'POST' || $givenToken === '' || ! hash_equals(DEPLOY_TOKEN_HASH, hash('sha256', $givenToken))) {
    http_response_code(404);

    exit;
}

ignore_user_abort(true);
set_time_limit(900);

$basePath = dirname(__DIR__);
$releasePath = $basePath.'/storage/app/release.zip';
$steps = [];

if (is_file($releasePath)) {
    if (! class_exists(ZipArchive::class)) {
        finishDeploy(500, [
            'ok' => false,
            'failed' => 'unzip',
            'output' => 'The PHP zip extension is off. Turn it on in cPanel under Select PHP Version > Extensions > zip.',
        ]);
    }

    $zip = new ZipArchive;
    $openResult = $zip->open($releasePath);

    if ($openResult !== true) {
        finishDeploy(500, ['ok' => false, 'failed' => 'unzip', 'output' => "Could not open the release zip (error {$openResult})."]);
    }

    $fileCount = $zip->numFiles;

    if (! $zip->extractTo($basePath)) {
        $zip->close();

        finishDeploy(500, ['ok' => false, 'failed' => 'unzip', 'output' => 'Could not unzip the release over the site.']);
    }

    $zip->close();
    unlink($releasePath);

    $steps['unzip'] = "Installed {$fileCount} files.";
} else {
    $steps['unzip'] = 'No release zip found; only running migrations and rebuilding caches.';
}

// Old cached config, routes and package lists can point at code that no longer exists,
// and would stop Laravel from starting, so they are removed before it boots.
foreach (glob($basePath.'/bootstrap/cache/*.php') ?: [] as $cacheFile) {
    unlink($cacheFile);
}

if (function_exists('opcache_reset')) {
    opcache_reset();
}

require $basePath.'/vendor/autoload.php';

$app = require $basePath.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

foreach (['migrate' => ['--force' => true], 'optimize:clear' => [], 'optimize' => []] as $command => $arguments) {
    try {
        $exitCode = $kernel->call($command, $arguments);
        $steps[$command] = trim($kernel->output());
    } catch (Throwable $exception) {
        $exitCode = 1;
        $steps[$command] = $exception->getMessage();
    }

    if ($exitCode !== 0) {
        finishDeploy(500, ['ok' => false, 'failed' => $command, 'output' => $steps]);
    }
}

finishDeploy(200, ['ok' => true, 'output' => $steps]);
