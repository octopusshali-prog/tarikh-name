@extends('panel.layouts.master')
@section('content')

    <div class="row mb-5">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold text-dark mb-1">مدیریت هدر</h4>
                <p class="text-muted small">تنظیمات هدر سایت (برند و منو)</p>
            </div>

            @if($headers->isEmpty())
                <a href="{{ route('panel.header.create') }}" class="btn btn-save">افزودن تنظیمات</a>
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
                    <th>نام برند</th>
                    <th>تعداد لینک</th>
                    <th>وضعیت</th>
                    <th width="260">عملیات</th>
                </tr>
                </thead>
                <tbody>
                @forelse($headers as $header)
                    <tr>
                        <td>{{ $header->id }}</td>
                        <td class="fw-semibold">{{ $header->brand_name }}</td>
                        <td><span class="badge bg-secondary">{{ $header->links_count }}</span></td>
                        <td>
                            @if($header->is_active)
                                <span class="badge bg-success">فعال</span>
                            @else
                                <span class="badge bg-danger">غیرفعال</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('panel.header.show', $header->id) }}" class="btn btn-sm btn-info">مشاهده</a>
                                <a href="{{ route('panel.header.edit', $header->id) }}" class="btn btn-sm btn-warning">ویرایش</a>
                                <form action="{{ route('panel.header.destroy', $header->id) }}" method="POST"
                                      onsubmit="return confirm('حذف شود؟')">
                                    @csrf
                                    @method('DELETE')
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
        <div class="mt-4">{{ $headers->links() }}</div>
    </div>

    <style>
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
        .action-buttons{display:flex;justify-content:center;gap:6px;flex-wrap:wrap;}
        .action-buttons .btn{min-width:65px;font-size:13px;font-weight:600;border-radius:6px;}
        .action-buttons form{margin:0;}
    </style>

@endsection