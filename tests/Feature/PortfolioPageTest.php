<?php

namespace Tests\Feature;

use Illuminate\Foundation\Vite;
use Tests\TestCase;

class PortfolioPageTest extends TestCase
{
    public function test_portfolio_page_uses_https_for_assets_when_forwarded_proto_is_https(): void
    {
        app(Vite::class)->useHotFile(storage_path('framework/testing/missing-hot-file'));

        $response = $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
        ])->get('/');

        $response->assertOk()
            ->assertSee('href="https://localhost:8000/build/assets/app-', false);
    }
}
