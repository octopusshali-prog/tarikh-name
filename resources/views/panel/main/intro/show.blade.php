@extends('panel.layouts.master')
@section('content')

    <div class="row mb-5">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold text-dark mb-1">جزئیات بخش معرفی</h4>
            </div>
            <a href="{{ route('panel.intro.index') }}" class="btn btn-secondary">بازگشت</a>
        </div>
    </div>

    <div class="card p-4">
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">عنوان معرفی</label>
            <div class="col-lg-9 pt-2"><strong>{{ $intro->intro_title }}</strong></div>
        </div>
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">متن معرفی</label>
            <div class="col-lg-9 pt-2">{!! nl2br(e($intro->intro_text)) !!}</div>
        </div>
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">عنوان نقل‌قول</label>
            <div class="col-lg-9 pt-2"><strong>{{ $intro->quote_title }}</strong></div>
        </div>
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">متن نقل‌قول</label>
            <div class="col-lg-9 pt-2">{!! nl2br(e($intro->quote_text)) !!}</div>
        </div>
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">وضعیت</label>
            <div class="col-lg-9 pt-2">
                @if($intro->is_active)
                    <span class="badge bg-success">فعال</span>
                @else
                    <span class="badge bg-danger">غیرفعال</span>
                @endif
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">تاریخ ایجاد</label>
            <div class="col-lg-9 pt-2">{{ $intro->created_at }}</div>
        </div>
    </div>

    <style>.col-form-label{font-weight:700;color:#2e3a59;}</style>

@endsection