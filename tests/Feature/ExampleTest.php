<?php

namespace Tests\Feature;

use App\Models\Konfigurasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate', ['--force' => true]);
        Konfigurasi::create([
            'app_name' => 'SiMAG',
            'app_tagline' => 'Sistem Manajemen Administrasi Guru',
            'login_quote' => 'Test quote.',
            'login_quote_author' => 'Test author',
        ]);
    }

    public function test_the_application_redirects_root_to_login(): void
    {
        $response = $this->get('/');

        $response->assertStatus(302);
    }

    public function test_login_page_returns_success(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }
}
