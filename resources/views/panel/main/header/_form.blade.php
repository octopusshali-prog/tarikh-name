<form action="{{ $action }}" method="POST">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <h6 class="fw-bold mb-3 text-primary">برند</h6>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">نام برند *</label>
        <div class="col-lg-9">
            <input type="text" name="brand_name" class="form-control"
                   value="{{ old('brand_name', $header->brand_name ?? 'نقش') }}" required>
            @error('brand_name') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">آیکن برند</label>
        <div class="col-lg-9">
            <input type="text" name="brand_icon" class="form-control"
                   value="{{ old('brand_icon', $header->brand_icon ?? '✥') }}"
                   placeholder="✥" maxlength="20">
            <small class="text-muted">یک کاراکتر یا نماد (مثل ✥ یا ✨)</small>
            @error('brand_icon') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <hr class="my-4">

    <h6 class="fw-bold mb-3 text-primary">منوی اصلی</h6>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">لینک‌های منو</label>
        <div class="col-lg-9">

            <div id="links-container">
                @php
                    $oldLinks = old('links', $header ? $header->links->map(fn($l) => [
                        'title' => $l->title,
                        'url' => $l->url,
                        'order' => $l->order,
                    ])->toArray() : []);
                @endphp

                @foreach($oldLinks as $i => $link)
                    <div class="link-row d-flex gap-2 mb-2 align-items-center">
                        <input type="text" name="links[{{ $i }}][title]" class="form-control"
                               placeholder="عنوان (مثل: خانه)" value="{{ $link['title'] ?? '' }}">
                        <input type="text" name="links[{{ $i }}][url]" class="form-control"
                               placeholder="آدرس (مثل: / یا /articles)" value="{{ $link['url'] ?? '' }}">
                        <input type="number" name="links[{{ $i }}][order]" class="form-control"
                               style="max-width:80px;" placeholder="ترتیب" value="{{ $link['order'] ?? $i }}">
                        <button type="button" class="btn btn-sm btn-danger remove-link">✕</button>
                    </div>
                @endforeach
            </div>

            <button type="button" id="add-link" class="btn btn-sm btn-primary mt-2">
                + افزودن لینک
            </button>

            <small class="text-muted d-block mt-2">اگر ترتیب خالی باشد، ترتیب ورودی اعمال می‌شود.</small>

            @error('links.*.title') <div class="text-danger mt-1">{{ $message }}</div> @enderror
            @error('links.*.url') <div class="text-danger mt-1">{{ $message }}</div> @enderror
        </div>
    </div>

    <hr class="my-4">

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">وضعیت</label>
        <div class="col-lg-9">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1"
                       {{ old('is_active', $header->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label">فعال باشد</label>
            </div>
        </div>
    </div>

    <div class="row mt-4 pt-3 border-top">
        <div class="col-12 text-center">
            <button type="submit" class="btn btn-save">{{ $header ? 'بروزرسانی' : 'ذخیره' }}</button>
        </div>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('links-container');
        const addBtn = document.getElementById('add-link');

        let nextIndex = container.querySelectorAll('.link-row').length;

        addBtn.addEventListener('click', function () {
            const row = document.createElement('div');
            row.className = 'link-row d-flex gap-2 mb-2 align-items-center';
            row.innerHTML = `
                <input type="text" name="links[${nextIndex}][title]" class="form-control" placeholder="عنوان (مثل: خانه)">
                <input type="text" name="links[${nextIndex}][url]" class="form-control" placeholder="آدرس (مثل: / یا /articles)">
                <input type="number" name="links[${nextIndex}][order]" class="form-control" style="max-width:80px;" placeholder="ترتیب" value="${nextIndex}">
                <button type="button" class="btn btn-sm btn-danger remove-link">✕</button>
            `;
            container.appendChild(row);
            nextIndex++;
        });

        container.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-link')) {
                e.target.closest('.link-row').remove();
            }
        });
    });
</script>