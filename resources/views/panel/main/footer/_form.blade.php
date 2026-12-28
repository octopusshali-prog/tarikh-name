<form action="{{ $action }}" method="POST" enctype="multipart/form-data">
    @csrf

    @if($method !== 'POST')
        @method($method)
    @endif

    {{-- ستون ۱: تصویر + نام + توضیحات --}}
    <h6 class="fw-bold mb-3 text-primary">ستون ۱ — معرفی </h6>

    {{-- تصویر --}}
    <div class="row mb-4">
        <label class="col-lg-3 col-form-label">تصویر </label>

        <div class="col-lg-9">

            @if($footer && $footer->image)
                <div class="mb-3">
                    <img
                        id="footer-image-preview"
                        src="{{ asset('storage/' . $footer->image) }}"
                        alt="{{ $footer->name }}"
                        style="width:130px;height:130px;object-fit:cover;border-radius:12px;border:1px solid #ddd;"
                    >
                    <p class="text-muted small mt-2">تصویر فعلی</p>
                </div>
            @else
                <div class="mb-3">
                    <img
                        id="footer-image-preview"
                        src=""
                        alt="پیش‌نمایش تصویر"
                        style="display:none;width:130px;height:130px;object-fit:cover;border-radius:12px;border:1px solid #ddd;"
                    >
                </div>
            @endif

            <input
                type="file"
                name="image"
                id="footer-image"
                class="form-control"
                accept="image/jpeg,image/png,image/webp"
            >

            <small class="text-muted d-block mt-2">
                فرمت‌های مجاز: JPG، PNG و WEBP | حداکثر حجم: ۲ مگابایت
            </small>

            <small class="text-muted d-block">
                در صورت ویرایش، برای حفظ تصویر فعلی نیازی به انتخاب تصویر جدید نیست.
            </small>

            @error('image')
                <span class="text-danger">{{ $message }}</span>
            @enderror

        </div>
    </div>

    {{-- نام --}}
    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">نام *</label>

        <div class="col-lg-9">
            <input
                type="text"
                name="name"
                class="form-control"
                value="{{ old('name', $footer->name ?? '') }}"
                placeholder="مثلاً: نقش"
                maxlength="100"
                required
            >

            @error('name')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    {{-- توضیحات --}}
    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">توضیحات *</label>

        <div class="col-lg-9">
            <textarea
                name="description"
                class="form-control"
                rows="4"
                placeholder="توضیحات کوتاه درباره برند..."
                required
            >{{ old('description', $footer->description ?? '') }}</textarea>

            @error('description')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <hr class="my-4">

    {{-- ستون ۲: دسترسی سریع --}}
    <h6 class="fw-bold mb-3 text-primary">ستون ۲ — دسترسی سریع</h6>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">عنوان ستون *</label>

        <div class="col-lg-9">
            <input
                type="text"
                name="links_title"
                class="form-control"
                value="{{ old('links_title', $footer->links_title ?? 'دسترسی سریع') }}"
                required
            >

            @error('links_title')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    {{-- لینک‌ها --}}
    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">لینک‌ها</label>

        <div class="col-lg-9">

            <div id="links-container">

                @php
                    $oldLinks = old('links', $footer ? $footer->links->map(fn($l) => [
                        'title' => $l->title,
                        'url' => $l->url,
                        'order' => $l->order,
                    ])->toArray() : []);
                @endphp

                @foreach($oldLinks as $i => $link)
                    <div class="link-row d-flex gap-2 mb-2 align-items-center">

                        <input
                            type="text"
                            name="links[{{ $i }}][title]"
                            class="form-control"
                            placeholder="عنوان (مثل: خانه)"
                            value="{{ $link['title'] ?? '' }}"
                        >

                        <input
                            type="text"
                            name="links[{{ $i }}][url]"
                            class="form-control"
                            placeholder="آدرس (مثل: / یا /articles)"
                            value="{{ $link['url'] ?? '' }}"
                        >

                        <input
                            type="number"
                            name="links[{{ $i }}][order]"
                            class="form-control"
                            style="max-width:80px;"
                            placeholder="ترتیب"
                            value="{{ $link['order'] ?? $i }}"
                        >

                        <button type="button" class="btn btn-sm btn-danger remove-link">
                            ✕
                        </button>

                    </div>
                @endforeach

            </div>

            <button type="button" id="add-link" class="btn btn-sm btn-primary mt-2">
                + افزودن لینک
            </button>

            <small class="text-muted d-block mt-2">
                اگر ترتیب خالی باشد، ترتیب ورودی اعمال می‌شود.
            </small>

            @error('links.*.title')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror

            @error('links.*.url')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror

        </div>
    </div>

    <hr class="my-4">

    {{-- ستون ۳: تماس --}}
    <h6 class="fw-bold mb-3 text-primary">ستون ۳ — تماس با ما</h6>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">عنوان ستون *</label>

        <div class="col-lg-9">
            <input
                type="text"
                name="contact_title"
                class="form-control"
                value="{{ old('contact_title', $footer->contact_title ?? 'تماس با ما') }}"
                required
            >

            @error('contact_title')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">ایمیل</label>

        <div class="col-lg-9">
            <input
                type="email"
                name="email"
                class="form-control"
                value="{{ old('email', $footer->email ?? '') }}"
                placeholder="info@example.com"
            >

            @error('email')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">تلفن</label>

        <div class="col-lg-9">
            <input
                type="text"
                name="phone"
                class="form-control"
                value="{{ old('phone', $footer->phone ?? '') }}"
                placeholder="۰۲۱-۱۲۳۴۵۶۷۸"
            >

            @error('phone')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <hr class="my-4">

    {{-- وضعیت --}}
    <div class="row mb-3">
        <label class="col-lg-3 col-form-label">وضعیت</label>

        <div class="col-lg-9">
            <div class="form-check form-switch">

                <input
                    class="form-check-input"
                    type="checkbox"
                    name="is_active"
                    value="1"
                    {{ old('is_active', $footer->is_active ?? true) ? 'checked' : '' }}
                >

                <label class="form-check-label">فعال باشد</label>

            </div>
        </div>
    </div>

    {{-- دکمه ذخیره --}}
    <div class="row mt-4 pt-3 border-top">
        <div class="col-12 text-center">

            <button type="submit" class="btn btn-save">
                {{ $footer ? 'بروزرسانی' : 'ذخیره' }}
            </button>

        </div>
    </div>

</form>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        // پیش‌نمایش تصویر
        const imageInput = document.getElementById('footer-image');
        const imagePreview = document.getElementById('footer-image-preview');

        imageInput.addEventListener('change', function () {

            const file = this.files[0];

            if (file) {
                imagePreview.src = URL.createObjectURL(file);
                imagePreview.style.display = 'block';
            }

        });

        // مدیریت لینک‌ها
        const container = document.getElementById('links-container');
        const addBtn = document.getElementById('add-link');

        let nextIndex = 0;

        container.querySelectorAll('.link-row input[name]').forEach(input => {
            const match = input.name.match(/^links\[(\d+)\]/);

            if (match) {
                nextIndex = Math.max(nextIndex, Number(match[1]) + 1);
            }
        });

        addBtn.addEventListener('click', function () {

            const row = document.createElement('div');

            row.className = 'link-row d-flex gap-2 mb-2 align-items-center';

            row.innerHTML = `
                <input
                    type="text"
                    name="links[${nextIndex}][title]"
                    class="form-control"
                    placeholder="عنوان (مثل: خانه)"
                >

                <input
                    type="text"
                    name="links[${nextIndex}][url]"
                    class="form-control"
                    placeholder="آدرس (مثل: / یا /articles)"
                >

                <input
                    type="number"
                    name="links[${nextIndex}][order]"
                    class="form-control"
                    style="max-width:80px;"
                    placeholder="ترتیب"
                    value="${nextIndex}"
                >

                <button type="button" class="btn btn-sm btn-danger remove-link">
                    ✕
                </button>
            `;

            container.appendChild(row);

            nextIndex++;

        });

        container.addEventListener('click', function (e) {

            if (e.target.closest('.remove-link')) {
                e.target.closest('.link-row').remove();
            }

        });

    });
</script>