<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class DeployHookTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['app.deploy_token_hash' => hash('sha256', 'correct-token')]);
    }

    public function test_deploy_runs_migrations_and_rebuilds_caches_with_the_right_token(): void
    {
        Artisan::shouldReceive('call')->once()->with('migrate', ['--force' => true])->andReturn(0);
        Artisan::shouldReceive('call')->once()->with('optimize:clear', [])->andReturn(0);
        Artisan::shouldReceive('call')->once()->with('optimize', [])->andReturn(0);
        Artisan::shouldReceive('output')->andReturn('done');

        $this->postJson('/deploy', [], ['X-Deploy-Token' => 'correct-token'])
            ->assertOk()
            ->assertJson(['ok' => true]);
    }

    public function test_deploy_reports_which_command_failed(): void
    {
        Artisan::shouldReceive('call')->once()->with('migrate', ['--force' => true])->andReturn(1);
        Artisan::shouldReceive('call')->never()->with('optimize', []);
        Artisan::shouldReceive('output')->andReturn('migration error');

        $this->postJson('/deploy', [], ['X-Deploy-Token' => 'correct-token'])
            ->assertServerError()
            ->assertJson(['ok' => false, 'failed' => 'migrate']);
    }

    public function test_deploy_is_hidden_with_a_wrong_or_missing_token(): void
    {
        Artisan::shouldReceive('call')->never();

        $this->postJson('/deploy', [], ['X-Deploy-Token' => 'wrong-token'])->assertNotFound();
        $this->postJson('/deploy', [], ['X-Deploy-Token' => ''])->assertNotFound();
        $this->postJson('/deploy')->assertNotFound();
    }
}
