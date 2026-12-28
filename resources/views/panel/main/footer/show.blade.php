@extends('panel.layouts.master')

@section('content')

    <div class="row mb-5">
        <div class="col-12 d-flex justify-content-between align-items-center">

            <div>
                <h4 class="fw-bold text-dark mb-1">
                    جزئیات تنظیمات فوتر
                </h4>
            </div>

            <a href="{{ route('panel.footer.index') }}" class="btn btn-secondary">
                بازگشت
            </a>

        </div>
    </div>

    {{-- ستون ۱: معرفی برند --}}
    <div class="card p-4 mb-4">

        <h6 class="fw-bold text-primary mb-4">
            ستون ۱ — معرفی 
        </h6>

        {{-- تصویر --}}
        <div class="row mb-4">

            <label class="col-lg-3 col-form-label">
                تصویر 
            </label>

            <div class="col-lg-9">

                @if($footer->image)

                    <img
                        src="{{ asset('storage/' . $footer->image) }}"
                        alt="{{ $footer->name }}"
                        style="width:150px;height:150px;object-fit:cover;border-radius:12px;"
                    >

                @else

                    <span class="text-muted">تصویری ثبت نشده است.</span>

                @endif

            </div>

        </div>

        {{-- نام --}}
        <div class="row mb-3">

            <label class="col-lg-3 col-form-label">
                نام
            </label>

            <div class="col-lg-9 pt-2">
                <strong>{{ $footer->name }}</strong>
            </div>

        </div>

        {{-- توضیحات --}}
        <div class="row mb-3">

            <label class="col-lg-3 col-form-label">
                توضیحات
            </label>

            <div class="col-lg-9 pt-2">
                {!! nl2br(e($footer->description)) !!}
            </div>

        </div>

    </div>

    {{-- ستون ۲: لینک‌ها --}}
    <div class="card p-4 mb-4">

        <h6 class="fw-bold text-primary mb-3">
            ستون ۲ — {{ $footer->links_title }}
        </h6>

        @if($footer->links->isEmpty())

            <div class="text-muted">
                هیچ لینکی ثبت نشده است.
            </div>

        @else

            <div class="table-responsive">

                <table class="table table-sm table-bordered text-center">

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
                                <td>
                                    <code>{{ $link->url }}</code>
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </div>

    {{-- ستون ۳: تماس --}}
    <div class="card p-4 mb-4">

        <h6 class="fw-bold text-primary mb-3">
            ستون ۳ — {{ $footer->contact_title }}
        </h6>

        <div class="row mb-3">

            <label class="col-lg-3 col-form-label">
                ایمیل
            </label>

            <div class="col-lg-9 pt-2">
                {{ $footer->email ?: '—' }}
            </div>

        </div>

        <div class="row mb-3">

            <label class="col-lg-3 col-form-label">
                تلفن
            </label>

            <div class="col-lg-9 pt-2">
                {{ $footer->phone ?: '—' }}
            </div>

        </div>

    </div>

    {{-- وضعیت و تاریخ --}}
    <div class="card p-4">

        <div class="row mb-3">

            <label class="col-lg-3 col-form-label">
                وضعیت
            </label>

            <div class="col-lg-9 pt-2">

                @if($footer->is_active)
                    <span class="badge bg-success">فعال</span>
                @else
                    <span class="badge bg-danger">غیرفعال</span>
                @endif

            </div>

        </div>

        <div class="row mb-3">

            <label class="col-lg-3 col-form-label">
                تاریخ ایجاد
            </label>

            <div class="col-lg-9 pt-2">
                {{ $footer->created_at }}
            </div>

        </div>

    </div>

    <style>
        .col-form-label {
            font-weight: 700;
            color: #2e3a59;
        }
    </style>

@endsection