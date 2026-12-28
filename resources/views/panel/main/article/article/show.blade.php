@extends('panel.layouts.master')
@section('content')

    <div class="row mb-5">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold text-dark mb-1">جزئیات مقاله</h4>
            </div>
            <a href="{{ route('panel.articles.index') }}" class="btn btn-secondary">بازگشت</a>
        </div>
    </div>

    <div class="card p-4 mb-4">
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">عنوان</label>
            <div class="col-lg-9 pt-2"><strong>{{ $article->title }}</strong></div>
        </div>

        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">Slug</label>
            <div class="col-lg-9 pt-2"><code>{{ $article->slug }}</code></div>
        </div>

        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">متن کوتاه (روی کارت)</label>
            <div class="col-lg-9 pt-2">{{ $article->excerpt }}</div>
        </div>

        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">وضعیت</label>
            <div class="col-lg-9 pt-2">
                @if($article->is_active)
                    <span class="badge bg-success">فعال</span>
                @else
                    <span class="badge bg-danger">غیرفعال</span>
                @endif
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">تاریخ ساخت</label>
            <div class="col-lg-9 pt-2">{{ $article->created_at }}</div>
        </div>
    </div>

    @if($article->image)
    <div class="card p-4 mb-4">
        <h6 class="fw-bold text-primary mb-3">تصویر</h6>
        <img src="{{ asset('storage/' . $article->image) }}"
             style="max-width:100%;max-height:300px;border-radius:8px;">
    </div>
    @endif

    <div class="card p-4">
        <h6 class="fw-bold text-primary mb-3">متن کامل</h6>
        <div>{!! nl2br(e($article->content)) !!}</div>
    </div>

    <style>.col-form-label{font-weight:700;color:#2e3a59;}</style>

@endsection