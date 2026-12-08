<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Who may open what, per system and per level (admin / manager / staff),
 * including accounts that belong to two or three systems at once.
 */
class PermissionsTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public static function matrix(): array
    {
        // [username, uri, allowed?]
        return [
            // ---------------- Portal / global admins ----------------
            ['super.admin', '/archive', true],
            ['super.admin', '/meetings/shield/roles', true],
            ['super.admin', '/followup/admin/users', true],
            ['portal.admin', '/archive/users', true],
            ['portal.admin', '/meetings/users', true],
            ['portal.admin', '/followup/admin/users', true],
            ['portal.admin', '/followup/admin/user-permissions', true],
            ['portal.admin', '/followup/signature-officers', true],

            // ---------------- Archive ----------------
            ['archive.admin', '/archive', true],
            ['archive.admin', '/archive/users', true],
            ['archive.admin', '/archive/departments', true],
            ['archive.admin', '/archive/general-reports', true],
            ['archive.admin', '/archive/workspace', true],
            ['archive.admin', '/meetings', false],
            ['archive.admin', '/followup/dashboard', false],

            ['archive.manager', '/archive', false],
            ['archive.manager', '/archive/users', false],
            ['archive.manager', '/archive/workspace', true],
            ['archive.manager', '/archive/workspace/subjects', true],
            ['archive.manager', '/archive/workspace/team', true],
            ['archive.manager', '/archive/workspace/activity-logs', true],

            ['archive.staff', '/archive', false],
            ['archive.staff', '/archive/departments', false],
            ['archive.staff', '/archive/workspace', true],
            ['archive.staff', '/archive/workspace/subjects/create', true],
            ['archive.staff', '/archive/workspace/team', false],
            ['archive.staff', '/archive/workspace/activity-logs', false],
            ['archive.staff', '/meetings', false],

            // ---------------- Meetings ----------------
            ['meetings.admin', '/meetings', true],
            ['meetings.admin', '/meetings/users', true],
            ['meetings.admin', '/meetings/users/create', true],
            ['meetings.admin', '/meetings/shield/roles', true],
            ['meetings.admin', '/meetings/categories/create', true],
            ['meetings.admin', '/archive', false],
            ['meetings.admin', '/archive/workspace', false],

            ['meetings.manager', '/meetings/meetings/create', true],
            ['meetings.manager', '/meetings/users', true],
            ['meetings.manager', '/meetings/users/create', false],
            ['meetings.manager', '/meetings/shield/roles', false],
            ['meetings.manager', '/meetings/categories', true],
            ['meetings.manager', '/meetings/categories/create', false],

            ['meetings.staff', '/meetings', true],
            ['meetings.staff', '/meetings/my-calendar', true],
            ['meetings.staff', '/meetings/meetings/create', true],
            ['meetings.staff', '/meetings/rooms', true],
            ['meetings.staff', '/meetings/users', false],
            ['meetings.staff', '/meetings/users/create', false],
            ['meetings.staff', '/meetings/shield/roles', false],
            ['meetings.staff', '/meetings/categories', false],
            ['meetings.staff', '/followup/dashboard', false],

            // ---------------- Follow-up ----------------
            ['followup.manager', '/followup/dashboard', true],
            ['followup.manager', '/followup/tasks/create', true],
            ['followup.manager', '/followup/signature-officers', true],
            ['followup.manager', '/followup/task-sources/create', true],
            ['followup.manager', '/followup/admin/users', false],
            ['followup.manager', '/archive/workspace', false],

            ['followup.supervisor', '/followup/tasks', true],
            ['followup.supervisor', '/followup/signature-officers', false],
            ['followup.supervisor', '/followup/admin/roles', false],

            ['followup.staff', '/followup/dashboard', true],
            ['followup.staff', '/followup/tasks/create', true],
            ['followup.staff', '/followup/signature-officers', false],
            ['followup.staff', '/followup/admin/users', false],
            ['followup.staff', '/meetings', false],

            // ---------------- Two systems, different levels ----------------
            // archive_manager + meetings_staff
            ['multi.two', '/portal', true],
            ['multi.two', '/archive', false],
            ['multi.two', '/archive/workspace/team', true],
            ['multi.two', '/meetings/meetings/create', true],
            ['multi.two', '/meetings/users', false],
            ['multi.two', '/followup/dashboard', false],

            // ---------------- Three systems, different levels ----------------
            // archive_staff + meetings_admin + followup_supervisor
            ['multi.three', '/archive', false],
            ['multi.three', '/archive/workspace', true],
            ['multi.three', '/archive/workspace/team', false],
            ['multi.three', '/meetings/users/create', true],
            ['multi.three', '/meetings/shield/roles', true],
            ['multi.three', '/followup/tasks', true],
            ['multi.three', '/followup/signature-officers', false],
        ];
    }

    #[DataProvider('matrix')]
    public function test_page_access(string $username, string $uri, bool $allowed): void
    {
        $user = User::where('username', $username)->firstOrFail();

        $status = $this->actingAs($user)->get($uri)->getStatusCode();

        if ($allowed) {
            $this->assertSame(200, $status, "$username should open $uri (got $status)");
        } else {
            $this->assertContains($status, [302, 403, 404], "$username must NOT open $uri (got $status)");
        }
    }

    public function test_guest_is_sent_to_login_everywhere(): void
    {
        foreach (['/portal', '/archive', '/archive/workspace', '/meetings', '/followup/dashboard'] as $uri) {
            $this->get($uri)->assertRedirect();
        }
    }

    public function test_inactive_account_cannot_open_any_system(): void
    {
        $user = User::where('username', 'pending.user')->firstOrFail();

        foreach (['/archive/workspace', '/meetings', '/followup/dashboard'] as $uri) {
            $this->assertNotSame(200, $this->actingAs($user)->get($uri)->getStatusCode(), $uri);
        }
    }

    public function test_each_system_reads_its_own_level(): void
    {
        $three = User::where('username', 'multi.three')->firstOrFail();

        $this->assertSame('staff', $three->systemLevel('archive'));
        $this->assertSame('admin', $three->systemLevel('meetings'));
        $this->assertSame('supervisor', $three->systemLevel('followup'));
        $this->assertFalse($three->isAdmin(), 'Meetings admin must not become Archive admin');

        $two = User::where('username', 'multi.two')->firstOrFail();
        $this->assertSame('manager', $two->systemLevel('archive'));
        $this->assertSame('staff', $two->systemLevel('meetings'));
        $this->assertNull($two->systemLevel('followup'));
    }

    /** The old shared `role` column must not leak a level from one system into another. */
    public function test_role_column_does_not_leak_between_systems(): void
    {
        $user = User::where('username', 'meetings.admin')->firstOrFail(); // role column = admin
        $user->assignRole(['archive_staff', 'followup_staff']);

        $this->assertSame('staff', $user->systemLevel('archive'));
        $this->assertFalse($user->isAdmin());
        $this->assertSame(403, $this->actingAs($user)->get('/archive')->getStatusCode());

        $this->assertSame('staff', $user->followupLevel());
        $this->assertStringContainsString('assignee_id', $user->visibleTasksQuery()->toSql());
    }

    public function test_portal_shows_only_granted_systems_with_level(): void
    {
        $two = User::where('username', 'multi.two')->firstOrFail();

        $this->actingAs($two)->get('/portal')
            ->assertOk()
            ->assertSee('/archive/workspace', false)
            ->assertSee(url('/meetings'), false)
            ->assertDontSee(url('/followup/dashboard'), false)
            ->assertSee('مدير')
            ->assertSee('موظف');
    }

    public function test_meetings_admin_cannot_escalate_or_wipe_other_systems(): void
    {
        $meetingsAdmin = User::where('username', 'meetings.admin')->firstOrFail();
        $three = User::where('username', 'multi.three')->firstOrFail();
        $this->actingAs($meetingsAdmin);

        $resource = \Modules\Meetings\Filament\Resources\UserResource::class;
        $this->assertNotContains('super_admin', $resource::assignableRoleNames());
        $this->assertNotContains('archive_admin', $resource::assignableRoleNames());

        // Changing the Meetings role keeps the Archive and Follow-up roles.
        $resource::syncAssignableRoles($three, ['meetings_staff', 'super_admin', 'archive_admin']);
        $three->refresh();
        $this->assertEqualsCanonicalizing(
            ['archive_staff', 'followup_supervisor', 'meetings_staff'],
            $three->getRoleNames()->all(),
        );

        // Global admins are not listed for (so cannot be edited by) a Meetings admin.
        $listed = $resource::getEloquentQuery()->pluck('username')->all();
        $this->assertNotContains('super.admin', $listed);
        $this->assertNotContains('portal.admin', $listed);
        $this->assertNotContains('archive.staff', $listed, 'Archive-only staff are not Meetings members');
        $this->assertContains('meetings.staff', $listed);

        $superAdmin = User::where('username', 'super.admin')->firstOrFail();
        $this->get("/meetings/users/{$superAdmin->id}/edit")->assertNotFound();
    }

    public function test_archive_admin_cannot_edit_portal_admins(): void
    {
        $this->actingAs(User::where('username', 'archive.admin')->firstOrFail());
        $superAdmin = User::where('username', 'super.admin')->firstOrFail();

        $this->get("/archive/users/{$superAdmin->id}/edit")->assertNotFound();
    }

    public function test_meetings_credentials_print_page(): void
    {
        $staff = User::where('username', 'meetings.staff')->firstOrFail();

        $this->actingAs(User::where('username', 'meetings.admin')->firstOrFail())
            ->get(route('meetings.users.print', $staff))->assertOk();

        $this->actingAs($staff)->get(route('meetings.users.print', $staff))->assertForbidden();
    }

    public function test_user_created_in_archive_screen_gets_archive_access(): void
    {
        $user = User::factory()->create(['role' => 'employee', 'is_active' => true]);
        \Modules\Archive\Filament\Admin\Resources\UserResource::syncArchiveRole($user);

        $this->assertTrue($user->fresh()->hasSystem('archive'));
        $this->assertSame('staff', $user->fresh()->systemLevel('archive'));

        $user->update(['role' => 'manager']);
        \Modules\Archive\Filament\Admin\Resources\UserResource::syncArchiveRole($user);
        $this->assertSame('manager', $user->fresh()->systemLevel('archive'));
        $this->assertFalse($user->fresh()->hasRole('archive_staff'));
    }
}
