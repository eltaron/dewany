<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * دخول سريع بحسابات الاختبار — يعمل في بيئة التطوير المحلية (APP_ENV=local) فقط.
 * في أي بيئة أخرى لا يُسجَّل المسار ولا تظهر الأزرار، ويُرجع الطلب 404.
 */
class QuickLoginController extends Controller
{
    /** @var array<string, array<string, string>> المجموعة => [اسم المستخدم => الوصف] */
    public const ACCOUNTS = [
        'الإدارة' => [
            'super.admin' => 'مدير المنظومة',
            'portal.admin' => 'مسؤول البوابة',
        ],
        'الأرشيف' => [
            'archive.admin' => 'مدير الأرشيف',
            'archive.manager' => 'مسؤول أرشيف',
            'archive.staff' => 'موظف أرشيف',
        ],
        'الاجتماعات' => [
            'meetings.admin' => 'مدير الاجتماعات',
            'meetings.manager' => 'مسؤول اجتماعات',
            'meetings.staff' => 'موظف اجتماعات',
        ],
        'المتابعة والتكليفات' => [
            'followup.manager' => 'مدير المتابعة',
            'followup.supervisor' => 'مشرف متابعة',
            'followup.staff' => 'موظف متابعة',
        ],
        'متعدد الأنظمة' => [
            'multi.two' => 'نظامان',
            'multi.three' => 'ثلاثة أنظمة',
        ],
    ];

    public static function enabled(): bool
    {
        return app()->environment('local');
    }

    public function __invoke(Request $request, string $username): RedirectResponse
    {
        abort_unless(self::enabled(), 404);

        $allowed = array_merge(...array_map('array_keys', array_values(self::ACCOUNTS)));
        abort_unless(in_array($username, $allowed, true), 404);

        $user = User::query()->where('username', $username)->first();

        if (! $user || ! $user->is_active) {
            return back()->withErrors([
                'login' => 'حساب الاختبار غير موجود أو غير مفعّل. شغّل: php artisan db:seed --class=UserSeeder',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('portal.dashboard'));
    }
}
