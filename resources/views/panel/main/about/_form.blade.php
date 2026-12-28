<form action="{{ $action }}" method="POST">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <h6 class="fw-bold mb-3 text-primary">پنل راست — «درباره نقش»</h6>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">متن کوچک بالا (eyebrow)</label>
        <div class="col-lg-9">
            <input type="text" name="quote_eyebrow" class="form-control"
                   value="{{ old('quote_eyebrow', $section->quote_eyebrow ?? 'درباره نقش') }}"
                   placeholder="درباره نقش">
            @error('quote_eyebrow') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">عنوان *</label>
        <div class="col-lg-9">
            <input type="text" name="quote_title" class="form-control"
                   value="{{ old('quote_title', $section->quote_title ?? '') }}"
                   placeholder="میراث فرهنگی، روایت امروز" required>
            @error('quote_title') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">متن *</label>
        <div class="col-lg-9">
            <textarea name="quote_text" class="form-control" rows="4" required>{{ old('quote_text', $section->quote_text ?? '') }}</textarea>
            @error('quote_text') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <hr class="my-4">

    <h6 class="fw-bold mb-3 text-primary">پنل چپ — «چرا اینجا می‌نویسیم؟»</h6>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">عنوان *</label>
        <div class="col-lg-9">
            <input type="text" name="intro_title" class="form-control"
                   value="{{ old('intro_title', $section->intro_title ?? '') }}"
                   placeholder="چرا اینجا می‌نویسیم؟" required>
            @error('intro_title') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">پاراگراف اول *</label>
        <div class="col-lg-9">
            <textarea name="intro_text_1" class="form-control" rows="3" required>{{ old('intro_text_1', $section->intro_text_1 ?? '') }}</textarea>
            @error('intro_text_1') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">پاراگراف دوم *</label>
        <div class="col-lg-9">
            <textarea name="intro_text_2" class="form-control" rows="3" required>{{ old('intro_text_2', $section->intro_text_2 ?? '') }}</textarea>
            @error('intro_text_2') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <hr class="my-4">

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">وضعیت</label>
        <div class="col-lg-9">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1"
                       {{ old('is_active', $section->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label">فعال باشد</label>
            </div>
        </div>
    </div>

    <div class="row mt-4 pt-3 border-top">
        <div class="col-12 text-center">
            <button type="submit" class="btn btn-save">{{ $section ? 'بروزرسانی' : 'ذخیره' }}</button>
        </div>
    </div>
</form>