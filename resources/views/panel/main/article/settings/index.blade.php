@extends('panel.layouts.master')
@section('content')

    <div class="row mb-5">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold text-dark mb-1">تنظیمات مقاله</h4>
                <p class="text-muted small">متن‌های ثابت صفحه مقالات</p>
            </div>
            @if($settings->isEmpty())
                <a href="{{ route('panel.article-settings.create') }}" class="btn btn-save">افزودن تنظیمات</a>
            @endif
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('status'))
        <div id="success-alert" class="alert alert-success">{{ session('status') }}</div>
        <script>
            setTimeout(() => {
                const a = document.getElementById('success-alert');
                if(a){ a.style.transition='opacity .5s'; a.style.opacity=0; setTimeout(()=>a.remove(),500); }
            }, 3000);
        </script>
    @endif

    <div class="card p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead>
                <tr>
                    <th>#</th>
                    <th>عنوان بنر</th>
                    <th>عنوان سایدبار</th>
                    <th>وضعیت</th>
                    <th width="260">عملیات</th>
                </tr>
                </thead>
                <tbody>
                @forelse($settings as $setting)
                    <tr>
                        <td>{{ $setting->id }}</td>
                        <td class="fw-semibold">{{ $setting->banner_title }}</td>
                        <td>{{ $setting->sidebar_title }}</td>
                        <td>
                            @if($setting->is_active)
                                <span class="badge bg-success">فعال</span>
                            @else
                                <span class="badge bg-danger">غیرفعال</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('panel.article-settings.show', $setting->id) }}" class="btn btn-sm btn-info">مشاهده</a>
                                <a href="{{ route('panel.article-settings.edit', $setting->id) }}" class="btn btn-sm btn-warning">ویرایش</a>
                                <form action="{{ route('panel.article-settings.destroy', $setting->id) }}" method="POST"
                                      onsubmit="return confirm('حذف شود؟')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">حذف</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted">تنظیماتی ثبت نشده است</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $settings->links() }}</div>
    </div>

    <style>
        .btn-save{background:linear-gradient(135deg,#4e73df 0%,#2e59d9 100%);color:#fff;border-radius:8px;padding:.6rem 1.2rem;font-weight:700;border:none;}
        .action-buttons{display:flex;justify-content:center;gap:6px;flex-wrap:wrap;}
        .action-buttons .btn{min-width:65px;font-size:13px;font-weight:600;border-radius:6px;}
        .action-buttons form{margin:0;}
    </style>

@endsection