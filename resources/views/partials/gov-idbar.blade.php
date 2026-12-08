<div class="kfs-idbar" role="contentinfo" aria-label="شريط الهوية الحكومية">
    <div class="kfs-container kfs-idbar__inner">
        <div class="kfs-idbar__side">
            <span class="kfs-flag" aria-hidden="true"><i></i><i></i><i></i></span>
            <strong>جمهورية مصر العربية</strong>
            <span class="kfs-idbar__sep"></span>
            <span class="kfs-idbar__gold">محافظة كفر الشيخ</span>
        </div>
        <div class="kfs-idbar__side kfs-idbar__end">
            <span>المنظومة الإدارية الموحدة — {{ config('app.name', 'ديواني') }}</span>
            <span class="kfs-idbar__sep"></span>
            <span>{{ now()->locale('ar')->translatedFormat('l j F Y') }}</span>
        </div>
    </div>
</div>
