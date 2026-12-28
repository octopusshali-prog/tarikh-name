@extends('panel.layouts.master')
@section('content')

    <div class="row mb-5">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold text-dark mb-1">تنظیمات SEO</h4>
                <p class="text-muted small">تنظیم عنوان، توضیحات و فاوآیکون سایت</p>
            </div>
            @if($settings->isEmpty())
                <a href="{{ route('panel.seo-settings.create') }}" class="btn btn-save">افزودن تنظیمات</a>
            @endif
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('status'))
        <div id="success-alert" class="alert alert-success">{{ session('status') }}</div>
        <script>
            setTimeout(() => { const a = document.getElementById('success-alert'); if(a){ a.style.opacity=0; setTimeout(()=>a.remove(),500); } }, 3000);
        </script>
    @endif

    <div class="card p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead>
                <tr>
                    <th>#</th>
                    <th>عنوان سایت</th>
                    <th>توضیحات</th>
                    <th width="260">عملیات</th>
                </tr>
                </thead>
                <tbody>
                @forelse($settings as $setting)
                    <tr>
                        <td>{{ $setting->id }}</td>
                        <td class="fw-semibold">{{ $setting->site_title }}</td>
                        <td>{{ Str::limit($setting->site_description, 50) }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('panel.seo-settings.edit', $setting->id) }}" class="btn btn-sm btn-warning">ویرایش</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-muted">تنظیماتی ثبت نشده است</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <style>
        .btn-save{background:linear-gradient(135deg,#4e73df 0%,#2e59d9 100%);color:#fff;border-radius:8px;padding:.6rem 1.2rem;font-weight:700;border:none;}
        .action-buttons{display:flex;justify-content:center;gap:6px;}
        .action-buttons .btn{min-width:65px;font-size:13px;font-weight:600;border-radius:6px;}
    </style>
@endsection