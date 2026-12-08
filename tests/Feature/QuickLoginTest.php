<?php

namespace Tests\Feature;

use App\Http\Controllers\Auth\QuickLoginController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuickLoginTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_disabled_outside_local_environment(): void
    {
        // بيئة الاختبار ليست local، فلا تظهر الأزرار ولا يعمل المسار
        $this->assertFalse(QuickLoginController::enabled());
        $this->get('/login')->assertOk()->assertDontSee('دخول سريع بحسابات الاختبار');
        $this->post('/login/quick/super.admin')->assertNotFound();
        $this->assertGuest();
    }

    public function test_logs_in_allowed_account_in_local(): void
    {
        $this->app['env'] = 'local';

        $this->withSession(['_token' => 't'])->post('/login/quick/archive.staff', ['_token' => 't'])
            ->assertRedirect(route('portal.dashboard'));

        $this->assertAuthenticated();
        $this->assertSame('archive.staff', auth()->user()->username);
    }

    public function test_rejects_accounts_outside_allowlist_in_local(): void
    {
        $this->app['env'] = 'local';

        $this->withSession(['_token' => 't'])->post('/login/quick/pending.user', ['_token' => 't'])->assertNotFound();
        $this->assertGuest();
    }
}
