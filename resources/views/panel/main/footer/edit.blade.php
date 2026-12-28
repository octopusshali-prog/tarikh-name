@extends('panel.layouts.master')

@section('content')

    <div class="row mb-5">
        <div class="col-12">
            <h4 class="fw-bold text-dark mb-1">ویرایش تنظیمات فوتر</h4>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card p-4">

        @include('panel.main.footer._form', [
            'action' => route('panel.footer.update', $footer->id),
            'method' => 'PUT',
            'footer' => $footer,
        ])

    </div>

    <style>
        .col-form-label {
            font-weight: 700;
            color: #2e3a59;
        }

        .btn-save {
            background: linear-gradient(135deg, #4e73df 0%, #2e59d9 100%);
            color: #fff;
            border-radius: 8px;
            padding: 0.6rem 1.2rem;
            font-size: 0.95rem;
            font-weight: 700;
            border: none;
        }
    </style>

@endsection