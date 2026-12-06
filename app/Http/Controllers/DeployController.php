<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class DeployController extends Controller
{
    /**
     * SHA-256 of the DEPLOY_TOKEN secret stored in GitHub. Only the hash lives here, so the
     * token cannot be recovered from the code. To change the token, put a new one in GitHub
     * and its hash here.
     */
    private const DEPLOY_TOKEN_HASH = '1684aff157f9df44d9b7e4bb00966070d5927d202a0bae634b45ced3be93d896';

    /**
     * Called by the GitHub deploy workflow after it has uploaded new files over FTP (the host
     * allows no SSH from GitHub): runs any new database migrations and rebuilds the caches.
     * Answers 404 unless the request carries the deploy token.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $expectedHash = (string) config('app.deploy_token_hash', self::DEPLOY_TOKEN_HASH);
        $givenToken = (string) $request->header('X-Deploy-Token');

        abort_if($givenToken === '' || ! hash_equals($expectedHash, hash('sha256', $givenToken)), 404);

        set_time_limit(300);

        $output = [];

        foreach (['migrate' => ['--force' => true], 'optimize:clear' => [], 'optimize' => []] as $command => $arguments) {
            $exitCode = Artisan::call($command, $arguments);
            $output[$command] = trim(Artisan::output());

            if ($exitCode !== 0) {
                return response()->json(['ok' => false, 'failed' => $command, 'output' => $output], 500);
            }
        }

        return response()->json(['ok' => true, 'output' => $output]);
    }
}
