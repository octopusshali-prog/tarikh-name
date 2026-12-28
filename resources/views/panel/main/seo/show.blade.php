@extends('panel.layouts.master')
@section('content')

    <div class="row mb-5">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold text-dark mb-1">جزئیات تنظیمات فوتر</h4>
            </div>
            <a href="{{ route('panel.footer.index') }}" class="btn btn-secondary">بازگشت</a>
        </div>
    </div>

    <div class="card p-4 mb-4">
        <h6 class="fw-bold text-primary mb-3">ستون ۱ — برند</h6>
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">نام برند</label>
            <div class="col-lg-9 pt-2"><strong>{{ $footer->brand_name }}</strong></div>
        </div>
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">متن معرفی</label>
            <div class="col-lg-9 pt-2">{!! nl2br(e($footer->brand_text)) !!}</div>
        </div>
    </div>

    <div class="card p-4 mb-4">
        <h6 class="fw-bold text-primary mb-3">ستون ۲ — {{ $footer->links_title }}</h6>

        @if($footer->links->isEmpty())
            <div class="text-muted">هیچ لینکی ثبت نشده است.</div>
        @else
            <table class="table table-sm table-bordered">
                <thead>
                <tr>
                    <th>ترتیب</th>
                    <th>عنوان</th>
                    <th>آدرس</th>
                </tr>
                </thead>
                <tbody>
                @foreach($footer->links as $link)
                    <tr>
                        <td>{{ $link->order }}</td>
                        <td>{{ $link->title }}</td>
                        <td><code>{{ $link->url }}</code></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="card p-4 mb-4">
        <h6 class="fw-bold text-primary mb-3">ستون ۳ — {{ $footer->contact_title }}</h6>
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">ایمیل</label>
            <div class="col-lg-9 pt-2">{{ $footer->email ?: '—' }}</div>
        </div>
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">تلفن</label>
            <div class="col-lg-9 pt-2">{{ $footer->phone ?: '—' }}</div>
        </div>
    </div>

    <div class="card p-4">
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">وضعیت</label>
            <div class="col-lg-9 pt-2">
                @if($footer->is_active)
                    <span class="badge bg-success">فعال</span>
                @else
                    <span class="badge bg-danger">غیرفعال</span>
                @endif
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-lg-3 col-form-label">تاریخ ایجاد</label>
            <div class="col-lg-9 pt-2">{{ $footer->created_at }}</div>
        </div>
    </div>

    <style>.col-form-label{font-weight:700;color:#2e3a59;}</style>

@endsection