@extends('panel.layouts.master')
@section('content')

    <div class="row mb-5">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold text-dark mb-1">جزئیات اسلایدر</h4>
                <p class="text-muted small">مشاهده اطلاعات اسلایدر</p>
            </div>

            <a href="{{ route('panel.sliders.index') }}" class="btn btn-secondary">بازگشت</a>
        </div>
    </div>

    <div class="card p-4 mb-4">

        <div class="row mb-3">
            <label class="col-lg-3 col-12 col-form-label">عنوان اسلایدر</label>
            <div class="col-lg-9 col-12 pt-2">
                <strong>{{ $slider->title }}</strong>
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-lg-3 col-12 col-form-label">متن کوچک بالا</label>
            <div class="col-lg-9 col-12 pt-2">{{ $slider->eyebrow ?: '—' }}</div>
        </div>

        <div class="row mb-3">
            <label class="col-lg-3 col-12 col-form-label">زیرعنوان</label>
            <div class="col-lg-9 col-12 pt-2">{{ $slider->subtitle ?: '—' }}</div>
        </div>

        <div class="row mb-3">
            <label class="col-lg-3 col-12 col-form-label">ترتیب</label>
            <div class="col-lg-9 col-12 pt-2">{{ $slider->order }}</div>
        </div>

        <div class="row mb-3">
            <label class="col-lg-3 col-12 col-form-label">وضعیت</label>
            <div class="col-lg-9 col-12 pt-2">
                @if($slider->is_active)
                    <span class="badge bg-success">فعال</span>
                @else
                    <span class="badge bg-danger">غیرفعال</span>
                @endif
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-lg-3 col-12 col-form-label">تاریخ ایجاد</label>
            <div class="col-lg-9 col-12 pt-2">{{ $slider->created_at }}</div>
        </div>

    </div>

    <div class="card p-4">

        <h5 class="mb-4 fw-bold">تصویر اسلایدر</h5>

        <div class="row">
            @if($slider->image)
                <div class="col-md-4 mb-4">
                    <div class="image-box">
                        <a href="{{ asset('storage/' . $slider->image) }}" target="_blank">
                            <img src="{{ asset('storage/' . $slider->image) }}" class="img-fluid">
                        </a>
                    </div>
                </div>
            @else
                <div class="text-muted">تصویری برای این اسلایدر ثبت نشده است</div>
            @endif
        </div>

    </div>

    <style>
        .col-form-label{font-weight:700;color:#2e3a59;}
        .image-box{border-radius:10px;overflow:hidden;box-shadow:0 3px 8px rgba(0,0,0,0.1);transition:0.3s;}
        .image-box:hover{transform:scale(1.03);}
        .image-box img{width:100%;height:160px;object-fit:cover;}
    </style>

@endsection