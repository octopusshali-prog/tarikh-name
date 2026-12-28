@extends('panel.layouts.master')
@section('content')

    <div class="row mb-5">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold text-dark mb-1">جزئیات بخش «درباره ما»</h4>
            </div>
            <a href="{{ route('panel.about.index') }}" class="btn btn-secondary">بازگشت</a>
        </div>
    </div>

    <div class="card p-4 mb-4">
        <h6 class="fw-bold text-primary mb-3">پنل راست — «درباره نقش»</h6>

        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">متن کوچک بالا</label>
            <div class="col-lg-9 pt-2">{{ $section->quote_eyebrow ?: '—' }}</div>
        </div>
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">عنوان</label>
            <div class="col-lg-9 pt-2"><strong>{{ $section->quote_title }}</strong></div>
        </div>
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">متن</label>
            <div class="col-lg-9 pt-2">{!! nl2br(e($section->quote_text)) !!}</div>
        </div>
    </div>

    <div class="card p-4 mb-4">
        <h6 class="fw-bold text-primary mb-3">پنل چپ — «چرا اینجا می‌نویسیم؟»</h6>

        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">عنوان</label>
            <div class="col-lg-9 pt-2"><strong>{{ $section->intro_title }}</strong></div>
        </div>
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">پاراگراف اول</label>
            <div class="col-lg-9 pt-2">{!! nl2br(e($section->intro_text_1)) !!}</div>
        </div>
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">پاراگراف دوم</label>
            <div class="col-lg-9 pt-2">{!! nl2br(e($section->intro_text_2)) !!}</div>
        </div>
    </div>

    <div class="card p-4">
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">وضعیت</label>
            <div class="col-lg-9 pt-2">
                @if($section->is_active)
                    <span class="badge bg-success">فعال</span>
                @else
                    <span class="badge bg-danger">غیرفعال</span>
                @endif
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">تاریخ ایجاد</label>
            <div class="col-lg-9 pt-2">{{ $section->created_at }}</div>
        </div>
    </div>

    <style>.col-form-label{font-weight:700;color:#2e3a59;}</style>

@endsection