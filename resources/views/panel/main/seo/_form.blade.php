<form action="{{ $action }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <div class="alert alert-info mb-4">
        <i class="fa fa-info-circle"></i> این تنظیمات در کدهای <code>&lt;head&gt;</code> سایت (برای موتورهای جستجو و تب مرورگر) اعمال می‌شود.
    </div>

    <div class="row mb-4">
        <label class="col-lg-3 col-form-label">عنوان سایت (Title) *</label>
        <div class="col-lg-9">
            <input type="text" name="site_title" class="form-control"
                   value="{{ old('site_title', $setting->site_title ?? 'صفحه اصلی | نقش') }}" required>
            <small class="text-muted d-block mt-2">
                این عنوان در بالای تب مرورگر (Browser Tab) و همچنین در نتایج جستجوی گوگل نمایش داده می‌شود.
            </small>
            @error('site_title') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="row mb-4">
        <label class="col-lg-3 col-form-label">توضیحات سایت (Description)</label>
        <div class="col-lg-9">
            <textarea name="site_description" class="form-control" rows="3">{{ old('site_description', $setting->site_description ?? 'قالب فارسی مقالات و یادداشت‌ها با الهام از معماری سنتی ایرانی و اسلامی') }}</textarea>
            <small class="text-muted d-block mt-2">
                این متن زیر عنوان سایت در نتایج گوگل نمایش داده می‌شود. پیشنهاد می‌شود بین ۱۲۰ تا ۱۶۰ کاراکتر باشد.
            </small>
            @error('site_description') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="row mb-4">
        <label class="col-lg-3 col-form-label">لوگوی تب مرورگر (Favicon)</label>
        <div class="col-lg-9">
            <input type="file" name="favicon" class="form-control" accept="image/*">
            <small class="text-muted d-block mt-2">
                این عکس کوچک در کنار عنوان سایت در تب مرورگر نمایش داده می‌شود. بهترین ابعاد: <b>۳۲×۳۲</b> یا <b>۶۴×۶۴</b> پیکسل (فرمت PNG).
            </small>
            @error('favicon') <span class="text-danger">{{ $message }}</span> @enderror
            
            @if($setting && $setting->favicon)
                <div class="mt-3 p-2 border rounded d-inline-block bg-light">
                    <span class="text-muted small d-block mb-1">فاوآیکون فعلی:</span>
                    <img src="{{ asset('storage/' . $setting->favicon) }}" style="height:32px; width:32px; object-fit:contain;">
                </div>
            @endif
        </div>
    </div>

    <div class="row mt-4 pt-3 border-top">
        <div class="col-12 text-center">
            <button type="submit" class="btn btn-save">{{ $setting ? 'بروزرسانی' : 'ذخیره' }}</button>
        </div>
    </div>
</form>