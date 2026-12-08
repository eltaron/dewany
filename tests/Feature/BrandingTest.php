<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The Diwani brand (name + logo) appears on every surface of the three systems. */
class BrandingTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_public_and_auth_pages_carry_the_brand(): void
    {
        $this->get('/')->assertOk()->assertSee('ديواني')->assertSee('brand/kfs-governorate.png', false);
        $this->get('/login')->assertOk()->assertSee('ديواني')->assertSee('brand/kfs-governorate.png', false);
    }

    public function test_every_system_carries_the_brand_and_design_system(): void
    {
        $this->actingAs(User::where('username', 'super.admin')->firstOrFail());

        $this->get('/portal')->assertOk()->assertSee('ديواني')->assertSee('css/kfs-royal.css', false);

        foreach (['/archive', '/archive/workspace', '/meetings'] as $panel) {
            $this->get($panel)->assertOk()
                ->assertSee('brand/kfs-governorate.png', false)
                ->assertSee('ديواني')
                ->assertSee('css/kfs-royal.css', false);
        }

        $this->get('/followup/dashboard')->assertOk()
            ->assertSee('brand/kfs-governorate.png', false)
            ->assertSee('ديواني')
            ->assertSee('css/kfs-followup.css', false);
    }

    public function test_brand_assets_exist(): void
    {
        foreach (['brand/kfs-governorate.png', 'brand/diwani-mark.svg', 'brand/diwani-mark-512.png', 'favicon/favicon.ico', 'favicon/apple-touch-icon.png'] as $file) {
            $this->assertFileExists(public_path($file));
        }
    }
}
