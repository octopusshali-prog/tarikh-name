<form action="{{ $action }}" method="POST">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">عنوان معرفی *</label>
        <div class="col-lg-9">
            <input type="text" name="intro_title" class="form-control"
                   value="{{ old('intro_title', $intro->intro_title ?? '') }}" required>
            @error('intro_title') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">متن معرفی *</label>
        <div class="col-lg-9">
            <textarea name="intro_text" class="form-control" rows="5" required>{{ old('intro_text', $intro->intro_text ?? '') }}</textarea>
            @error('intro_text') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">عنوان نقل‌قول *</label>
        <div class="col-lg-9">
            <input type="text" name="quote_title" class="form-control"
                   value="{{ old('quote_title', $intro->quote_title ?? '') }}" required>
            @error('quote_title') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">متن نقل‌قول *</label>
        <div class="col-lg-9">
            <textarea name="quote_text" class="form-control" rows="4" required>{{ old('quote_text', $intro->quote_text ?? '') }}</textarea>
            @error('quote_text') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">وضعیت</label>
        <div class="col-lg-9">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1"
                       {{ old('is_active', $intro->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label">فعال باشد</label>
            </div>
        </div>
    </div>

    <div class="row mt-4 pt-3 border-top">
        <div class="col-12 text-center">
            <button type="submit" class="btn btn-save">{{ $intro ? 'بروزرسانی' : 'ذخیره' }}</button>
        </div>
    </div>
</form>