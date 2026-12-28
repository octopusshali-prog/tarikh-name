<form action="{{ $action }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">عنوان یادداشت *</label>
        <div class="col-lg-9">
            <input type="text" name="title" class="form-control"
                   value="{{ old('title', $note->title ?? '') }}" required>
            @error('title') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">متن کوتاه (روی کارت) *</label>
        <div class="col-lg-9">
            <textarea name="excerpt" class="form-control" rows="2" maxlength="500" required>{{ old('excerpt', $note->excerpt ?? '') }}</textarea>
            <small class="text-muted">حداکثر ۵۰۰ کاراکتر — در کارت‌های صفحه یادداشت‌ها نمایش داده می‌شود.</small>
            @error('excerpt') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">متن کامل یادداشت *</label>
        <div class="col-lg-9">
            <textarea name="content" class="form-control" rows="10" required>{{ old('content', $note->content ?? '') }}</textarea>
            @error('content') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">تصویر {{ $note ? '(خالی بگذار تا تغییر نکند)' : '*' }}</label>
        <div class="col-lg-9">
            <input type="file" name="image" class="form-control" accept="image/*"
                   id="imageInput" {{ $note ? '' : 'required' }}>
            @error('image') <span class="text-danger">{{ $message }}</span> @enderror
            @if($note && $note->image)
                <img src="{{ asset('storage/' . $note->image) }}"
                     style="height:120px;border-radius:8px;margin-top:10px;">
            @endif
        </div>
    </div>

    <div id="preview" class="row mb-3"></div>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">وضعیت</label>
        <div class="col-lg-9">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1"
                       {{ old('is_active', $note->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label">فعال باشد (در سایت نمایش داده شود)</label>
            </div>
        </div>
    </div>

    @php
        $commentsEnabled = old() ? (bool) old('comments_enabled') : (bool) ($note->comments_enabled ?? false);
    @endphp
    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">امکان ثبت نظر کاربران</label>
        <div class="col-lg-9">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="comments_enabled" id="commentsEnabled" value="1"
                       {{ $commentsEnabled ? 'checked' : '' }}>
                <label class="form-check-label" for="commentsEnabled">فعال باشد (کاربران بتوانند برای این یادداشت نظر ثبت کنند)</label>
            </div>
            @error('comments_enabled') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="row mt-4 pt-3 border-top">
        <div class="col-12 text-center">
            <button type="submit" class="btn btn-save">{{ $note ? 'بروزرسانی' : 'ذخیره' }}</button>
        </div>
    </div>
</form>

<script>
    const input = document.getElementById('imageInput');
    if (input) {
        input.addEventListener('change', function () {
            const preview = document.getElementById('preview');
            preview.innerHTML = '';
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => {
                    const col = document.createElement('div');
                    col.className = 'col-md-3 mb-3';
                    col.innerHTML = `<img src="${e.target.result}" class="img-fluid" style="border-radius:8px;">`;
                    preview.appendChild(col);
                };
                reader.readAsDataURL(file);
            }
        });
    }
</script>