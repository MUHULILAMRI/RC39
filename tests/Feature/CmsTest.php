<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_admin_requires_authentication(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/appearance')->assertRedirect('/admin/login');
        $this->get('/admin/vehicles')->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_with_seeded_credentials(): void
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@rentalcar39.com',
            'password' => 'rc39admin123',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticated();
        $this->get('/admin')->assertStatus(200)->assertSee('Dashboard');
    }

    public function test_admin_can_update_theme_colors_and_fonts(): void
    {
        $user = User::where('email', 'admin@rentalcar39.com')->firstOrFail();

        $this->actingAs($user)
            ->put('/admin/appearance', [
                'primary_color' => '#1D4ED8',
                'primary_hover_color' => '#1E40AF',
                'accent_color' => '#93C5FD',
                'display_font' => 'Space Grotesk',
                'body_font' => 'Inter',
                'default_theme' => 'dark',
            ])
            ->assertSessionHas('success');

        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('--rc-primary: #1D4ED8', false);
        $home->assertSee('Space Grotesk');
    }

    public function test_admin_can_create_and_delete_vehicle(): void
    {
        $user = User::where('email', 'admin@rentalcar39.com')->firstOrFail();

        $this->actingAs($user)
            ->post('/admin/vehicles', [
                'name' => 'Toyota Fortuner VRZ',
                'brand' => 'Toyota',
                'category' => 'SUV',
                'year' => 2024,
                'capacity' => 7,
                'transmission' => 'Automatic',
                'fuel' => 'Diesel',
                'services' => ['lepas-kunci', 'dengan-sopir'],
                'image' => 'images/vehicles/pajero-sport.jpg',
                'featured' => '1',
            ])
            ->assertRedirect('/admin/vehicles');

        $this->assertDatabaseHas('vehicles', ['slug' => 'toyota-fortuner-vrz']);
        $this->get('/armada')->assertSee('Toyota Fortuner VRZ');

        $vehicle = Vehicle::where('slug', 'toyota-fortuner-vrz')->firstOrFail();
        $this->actingAs($user)
            ->delete("/admin/vehicles/{$vehicle->id}")
            ->assertRedirect('/admin/vehicles');

        $this->assertDatabaseMissing('vehicles', ['id' => $vehicle->id]);
    }

    public function test_admin_can_create_vehicle_with_local_upload(): void
    {
        $user = User::where('email', 'admin@rentalcar39.com')->firstOrFail();
        $file = UploadedFile::fake()->image('avanza.png', 400, 300);

        $this->actingAs($user)
            ->post('/admin/vehicles', [
                'name' => 'Toyota Avanza Veloz',
                'brand' => 'Toyota',
                'category' => 'MPV',
                'year' => 2025,
                'capacity' => 7,
                'transmission' => 'Automatic',
                'fuel' => 'Bensin',
                'services' => ['lepas-kunci'],
                'image_file' => $file,
            ])
            ->assertRedirect('/admin/vehicles');

        $vehicle = Vehicle::where('slug', 'toyota-avanza-veloz')->firstOrFail();
        $this->assertStringStartsWith('uploads/vehicles/', $vehicle->image);
        $this->assertFileExists(public_path($vehicle->image));
        @unlink(public_path($vehicle->image));
    }

    public function test_admin_can_create_vehicle_with_image_url_saved_locally(): void
    {
        $user = User::where('email', 'admin@rentalcar39.com')->firstOrFail();
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        Http::fake([
            'https://example.com/mobil.png' => Http::response($pngBytes, 200, ['Content-Type' => 'image/png']),
        ]);

        $this->actingAs($user)
            ->post('/admin/vehicles', [
                'name' => 'Honda Brio RS',
                'brand' => 'Honda',
                'category' => 'City Car',
                'year' => 2025,
                'capacity' => 5,
                'transmission' => 'Automatic',
                'fuel' => 'Bensin',
                'services' => ['lepas-kunci'],
                'image_url' => 'https://example.com/mobil.png',
            ])
            ->assertRedirect('/admin/vehicles');

        $vehicle = Vehicle::where('slug', 'honda-brio-rs')->firstOrFail();
        $this->assertStringStartsWith('uploads/vehicles/', $vehicle->image);
        $this->assertFileExists(public_path($vehicle->image));
        @unlink(public_path($vehicle->image));
    }
}
