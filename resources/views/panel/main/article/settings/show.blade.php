@extends('panel.layouts.master')
@section('content')
    <div class="row mb-5">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h4 class="fw-bold text-dark mb-1">جزئیات تنظیمات مقاله</h4>
            <a href="{{ route('panel.article-settings.index') }}" class="btn btn-secondary">بازگشت</a>
        </div>
    </div>

    <div class="card p-4">
        <div class="row mb-3"><label class="col-lg-3 col-form-label">Eyebrow</label><div class="col-lg-9 pt-2">{{ $setting->banner_eyebrow ?: '—' }}</div></div>
        <div class="row mb-3"><label class="col-lg-3 col-form-label">عنوان</label><div class="col-lg-9 pt-2"><strong>{{ $setting->banner_title }}</strong></div></div>
        <div class="row mb-3"><label class="col-lg-3 col-form-label">توضیحات</label><div class="col-lg-9 pt-2">{!! nl2br(e($setting->banner_description)) !!}</div></div>
        <hr>
        <div class="row mb-3"><label class="col-lg-3 col-form-label">عنوان سایدبار</label><div class="col-lg-9 pt-2">{{ $setting->sidebar_title ?: '—' }}</div></div>
        <div class="row mb-3"><label class="col-lg-3 col-form-label">متن سایدبار</label><div class="col-lg-9 pt-2">{!! nl2br(e($setting->sidebar_text)) !!}</div></div>
        <hr>
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">وضعیت</label>
            <div class="col-lg-9 pt-2">
                @if($setting->is_active) <span class="badge bg-success">فعال</span>
                @else <span class="badge bg-danger">غیرفعال</span> @endif
            </div>
        </div>
    </div>

    <style>.col-form-label{font-weight:700;color:#2e3a59;}</style>
@endsection