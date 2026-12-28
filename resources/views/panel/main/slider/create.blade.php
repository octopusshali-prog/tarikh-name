@extends('panel.layouts.master')
@section('content')

    <div class="row mb-5">
        <div class="col-12">
            <h4 class="fw-bold text-dark mb-1">ایجاد اسلایدر</h4>
            <p class="text-muted small">افزودن اسلایدر جدید به سایت</p>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card p-4">

        <form action="{{ route('panel.sliders.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- عنوان --}}
            <div class="row mb-3">
                <label class="col-lg-3 col-12 col-form-label">عنوان *</label>
                <div class="col-lg-9 col-12">
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                </div>
            </div>

            {{-- متن کوچک بالا (eyebrow) --}}
            <div class="row mb-3">
                <label class="col-lg-3 col-12 col-form-label">متن کوچک بالا</label>
                <div class="col-lg-9 col-12">
                    <input type="text" name="eyebrow" class="form-control" value="{{ old('eyebrow') }}">
                </div>
            </div>

            {{-- زیرعنوان --}}
            <div class="row mb-3">
                <label class="col-lg-3 col-12 col-form-label">زیرعنوان</label>
                <div class="col-lg-9 col-12">
                    <textarea name="subtitle" class="form-control" rows="3">{{ old('subtitle') }}</textarea>
                </div>
            </div>

            {{-- ترتیب --}}
            <div class="row mb-3">
                <label class="col-lg-3 col-12 col-form-label">ترتیب نمایش</label>
                <div class="col-lg-9 col-12">
                    <input type="number" name="order" class="form-control" value="{{ old('order', 0) }}" min="0">
                </div>
            </div>

            {{-- وضعیت --}}
            <div class="row mb-3">
                <label class="col-lg-3 col-12 col-form-label">وضعیت</label>
                <div class="col-lg-9 col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                        <label class="form-check-label">فعال باشد</label>
                    </div>
                </div>
            </div>

            {{-- تصویر --}}
            <div class="row mb-4">
                <label class="col-lg-3 col-12 col-form-label">تصویر اسلایدر *</label>
                <div class="col-lg-9 col-12">
                    <input type="file" name="image" class="form-control" accept="image/*" id="imageInput" required>
                    <small class="text-muted">فقط یک تصویر انتخاب کنید</small>
                </div>
            </div>

            <div id="preview" class="row mb-4"></div>

            <div class="row mt-4 pt-3 border-top">
                <div class="col-12 text-center">
                    <button type="submit" class="btn btn-save">ثبت اسلایدر</button>
                </div>
            </div>

        </form>

    </div>

    <style>
        .col-form-label{font-weight:700;color:#2e3a59;}
        .btn-save{
            background: linear-gradient(135deg, #4e73df 0%, #2e59d9 100%);
            color:#fff;border-radius:8px;padding:0.6rem 1.2rem;
            font-size:0.95rem;font-weight:700;border:none;
            transition:all 0.3s ease;box-shadow:0 3px 6px rgba(46,89,217,0.3);
        }
        .btn-save:hover{
            background: linear-gradient(135deg, #2e59d9 0%, #1e4acf 100%);
            transform:translateY(-1px);box-shadow:0 6px 12px rgba(46,89,217,0.4);
        }
        #preview img{height:120px;object-fit:cover;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.2);}
    </style>

    <script>
        document.getElementById('imageInput').addEventListener('change', function(){
            const preview = document.getElementById('preview');
            preview.innerHTML = '';
            const file = this.files[0];
            if(file){
                const reader = new FileReader();
                reader.onload = function(e){
                    const col = document.createElement('div');
                    col.className = 'col-md-3 mb-3';
                    col.innerHTML = `<img src="${e.target.result}" class="img-fluid">`;
                    preview.appendChild(col);
                }
                reader.readAsDataURL(file);
            }
        });
    </script>

@endsection