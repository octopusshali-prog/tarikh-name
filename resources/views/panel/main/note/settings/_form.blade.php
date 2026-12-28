<form action="{{ $action }}" method="POST">
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <h6 class="fw-bold mb-3 text-primary">بنر بالای صفحه</h6>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">متن کوچک بالا (eyebrow)</label>
        <div class="col-lg-9">
            <input type="text" name="banner_eyebrow" class="form-control"
                   value="{{ old('banner_eyebrow', $setting->banner_eyebrow ?? 'حاشیه‌هایی برای اندیشیدن') }}">
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">عنوان *</label>
        <div class="col-lg-9">
            <input type="text" name="banner_title" class="form-control"
                   value="{{ old('banner_title', $setting->banner_title ?? 'یادداشت‌ها') }}" required>
            @error('banner_title') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">توضیحات</label>
        <div class="col-lg-9">
            <textarea name="banner_description" class="form-control" rows="2">{{ old('banner_description', $setting->banner_description ?? 'نوشته‌های کوتاه، ایده‌های روزانه و جرقه‌هایی که ارزش نگه‌داشتن دارند.') }}</textarea>
        </div>
    </div>

    <hr class="my-4">

    <h6 class="fw-bold mb-3 text-primary">سایدبار</h6>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">عنوان سایدبار</label>
        <div class="col-lg-9">
            <input type="text" name="sidebar_title" class="form-control"
                   value="{{ old('sidebar_title', $setting->sidebar_title ?? 'یادداشت چیست؟') }}">
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">متن سایدبار</label>
        <div class="col-lg-9">
            <textarea name="sidebar_text" class="form-control" rows="3">{{ old('sidebar_text', $setting->sidebar_text ?? 'یادداشت فضایی برای ثبت سریع ایده‌ها و مشاهده‌هاست؛ کوتاه، شخصی و همیشه در حال شکل‌گرفتن.') }}</textarea>
        </div>
    </div>

    <hr class="my-4">

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">وضعیت</label>
        <div class="col-lg-9">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1"
                       {{ old('is_active', $setting->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label">فعال باشد</label>
            </div>
        </div>
    </div>

    <div class="row mt-4 pt-3 border-top">
        <div class="col-12 text-center">
            <button type="submit" class="btn btn-save">{{ $setting ? 'بروزرسانی' : 'ذخیره' }}</button>
        </div>
    </div>
</form>