<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Crawls every GET page of the three systems as every seeded account and
 * writes the status-code matrix to storage/logs/page-access-matrix.txt.
 *
 * Each request runs in a freshly booted application (on a temporary SQLite
 * file) so no Livewire/Filament state leaks from one request to the next.
 *
 * Run on demand:  php artisan test --group=matrix
 *
 * @group matrix
 */
class PageAccessMatrixTest extends TestCase
{
    private string $db;

    protected function setUp(): void
    {
        $this->db = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'diwani-matrix.sqlite';
        @unlink($this->db);
        touch($this->db);
        putenv("DB_DATABASE={$this->db}");
        $_ENV['DB_DATABASE'] = $_SERVER['DB_DATABASE'] = $this->db;

        parent::setUp();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        @unlink($this->db);
    }

    public function test_build_page_access_matrix(): void
    {
        Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);
        $this->seedSampleRecords();

        $uris = $this->pageUris();
        $usernames = User::orderBy('id')->pluck('username')->all();

        $lines = [];
        $errors = [];
        foreach ($usernames as $username) {
            foreach ($uris as $uri) {
                $this->refreshApplication();
                $user = User::where('username', $username)->first();
                try {
                    $res = $this->actingAs($user)->get('/' . $uri);
                    $code = (string) $res->getStatusCode();
                    $msg = $res->exception?->getMessage();
                } catch (\Throwable $e) {
                    $code = 'EXC';
                    $msg = get_class($e) . ': ' . $e->getMessage();
                }
                $lines[] = sprintf('%-22s %-48s %s', $username, $uri, $code);
                if ($code === 'EXC' || (int) $code >= 500) {
                    $errors[] = "$username /$uri => " . substr(strip_tags((string) $msg), 0, 400);
                }
            }
        }

        file_put_contents(
            storage_path('logs/page-access-matrix.txt'),
            implode("\n", $lines) . "\n\nERRORS:\n" . implode("\n", $errors) . "\n"
        );

        $this->assertSame([], $errors, implode("\n", $errors));
    }

    /** Every GET page under the systems, with {params} filled by the first record. */
    private function pageUris(): array
    {
        $ids = [
            'record' => null, // resolved per prefix below
        ];

        $first = fn (string $table) => \DB::table($table)->orderBy('id')->value('id');

        $map = [
            'archive/departments/{record}' => $first('departments'),
            'archive/subjects/{record}' => $first('subjects'),
            'archive/workspace/subjects/{record}' => $first('subjects'),
            'archive/users/{record}' => $first('users'),
            'meetings/categories/{record}' => $first('categories'),
            'meetings/meetings/{record}' => $first('meetings'),
            'meetings/rooms/{record}' => $first('rooms'),
            'meetings/users/{record}' => $first('users'),
            'meetings/shield/roles/{record}' => $first('roles'),
            'followup/tasks/{task}' => $first('task_assignments'),
            'followup/task-entities/{taskEntity}' => $first('task_entities'),
            'followup/task-sources/{taskSource}' => $first('task_sources'),
            'followup/signature-officers/{signature_officer}' => $first('signature_officers'),
            'followup/admin/roles/{role}' => $first('roles'),
            'followup/admin/users/{user}' => $first('users'),
            'followup/admin/user-permissions/{user}' => $first('users'),
        ];

        return collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($r) => in_array('GET', $r->methods()))
            ->map(fn ($r) => $r->uri())
            ->filter(fn ($u) => preg_match('#^(portal|archive|meetings|followup)#', $u))
            ->reject(fn ($u) => str_contains($u, 'notifications'))
            ->map(function ($u) use ($map) {
                if (! str_contains($u, '{')) {
                    return $u;
                }
                foreach ($map as $prefix => $id) {
                    if (str_starts_with($u, $prefix) && $id) {
                        return preg_replace('/\{[^}]+\}/', (string) $id, $u, 1);
                    }
                }

                return null;
            })
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /** Minimal records so record pages (view/edit) can be crawled too. */
    private function seedSampleRecords(): void
    {
        $admin = User::where('username', 'admin')->first();
        $now = now();

        if (\Schema::hasTable('rooms') && ! \DB::table('rooms')->exists()) {
            \DB::table('rooms')->insert(['name' => 'قاعة الاجتماعات الكبرى', 'created_at' => $now, 'updated_at' => $now]);
        }
    }
}
