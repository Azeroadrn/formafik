<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('BEM FIK UPNVJ')
            ->assertSee('Senat Mahasiswa FIK UPNVJ')
            ->assertSee('HIMA Informatika (HMIF)');
    }

    public function test_katalog_can_be_filtered_by_kategori(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/?kategori=BEM')
            ->assertStatus(200)
            ->assertSee('BEM FIK UPNVJ')
            ->assertDontSee('HIMA Informatika (HMIF)');
    }
}
