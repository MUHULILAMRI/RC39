<?php

namespace Tests\Feature;

use Tests\TestCase;

class Rc39PagesTest extends TestCase
{
    public function test_homepage_renders_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Your Journey,');
        $response->assertSee('Our Priority.');
        $response->assertSee('Rental Lepas Kunci');
        $response->assertSee('Rental dengan Sopir');
        $response->assertSee('Ready for Your Next Journey?');
    }

    public function test_fleet_page_renders_and_filters_correctly(): void
    {
        $response = $this->get('/armada');
        $response->assertStatus(200);
        $response->assertSee('Toyota Avanza');
        $response->assertSee('Lexus ES 300h');

        $filtered = $this->get('/armada?q=Avanza&category=MPV');
        $filtered->assertStatus(200);
        $filtered->assertSee('Toyota Avanza');
    }

    public function test_vehicle_detail_renders_and_invalid_slug_returns_404(): void
    {
        $response = $this->get('/armada/toyota-avanza');
        $response->assertStatus(200);
        $response->assertSee('Toyota Avanza');
        $response->assertSee('Informasi Kendaraan via WhatsApp');
        $response->assertSee('https://wa.me/');

        $notFound = $this->get('/armada/kendaraan-tidak-tersedia');
        $notFound->assertStatus(404);
    }

    public function test_about_page_renders_successfully(): void
    {
        $response = $this->get('/tentang-kami');

        $response->assertStatus(200);
        $response->assertSee('More Than Just a Ride.');
        $response->assertSee('Misi Rental Car 39');
    }

    public function test_contact_page_renders_successfully(): void
    {
        $response = $this->get('/kontak');

        $response->assertStatus(200);
        $response->assertSee('https://wa.me/');
        $response->assertSee('maps/embed');
    }
}
