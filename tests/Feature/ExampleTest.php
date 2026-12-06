<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('SELAMAT DATANG KEMBALI');
    }

    public function test_admin_dashboard_displays_academic_summary(): void
    {
        $response = $this->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('RUANG KENDALI ADMIN');
        $response->assertSee('Mahasiswa');
    }
}
