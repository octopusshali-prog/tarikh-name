
@extends('app.layouts.master')

@section('content')

  @php
    $bannerEyebrow = $settings->banner_eyebrow ?? 'حاشیه‌هایی برای اندیشیدن';
    $bannerTitle = $settings->banner_title ?? 'یادداشت‌ها';
    $bannerDesc = $settings->banner_description ?? 'نوشته‌های کوتاه، ایده‌های روزانه و جرقه‌هایی که ارزش نگه‌داشتن دارند.';
    $sidebarTitle = $settings->sidebar_title ?? 'یادداشت چیست؟';
    $sidebarText = $settings->sidebar_text ?? 'یادداشت فضایی برای ثبت سریع ایده‌ها و مشاهده‌هاست؛ کوتاه، شخصی و همیشه در حال شکل‌گرفتن.';
  @endphp

  <section class="page-banner">
    <div class="container">
      <span class="eyebrow">{{ $bannerEyebrow }}</span>
      <h1>{{ $bannerTitle }}</h1>
      <p>{{ $bannerDesc }}</p>
    </div>
  </section>

  <section class="section">
    <div class="container content-layout custom-notes-layout">

      {{-- بخش اصلی (لیست یادداشت‌ها) --}}
      <div class="notes-list-area">

        @if($notes->isEmpty())
          <div class="empty-state">هنوز یادداشتی منتشر نشده است.</div>
        @else

          <div class="card-grid custom-notes-grid">

            @foreach($notes as $note)

              <article class="article-card custom-note-card" data-searchable>

                {{-- عکس یادداشت --}}
                @if($note->image)
                  <a href="{{ route('notes.show', $note->slug) }}" class="card-image custom-note-image">
                    <img src="{{ asset('storage/' . $note->image) }}" alt="{{ $note->title }}">
                  </a>
                @endif

                {{-- محتوای کارت --}}
                <div class="card-body">

                  <h3>
                    <a href="{{ route('notes.show', $note->slug) }}" style="color: inherit; text-decoration: none;">
                      {{ $note->title }}
                    </a>
                  </h3>

                  {{-- نمایش حداکثر 150 کاراکتر از توضیحات --}}
                  <p>{{ \Illuminate\Support\Str::limit($note->excerpt, 150, '...') }}</p>

                  <div class="card-meta">
                    <span>{{ $note->created_at }}</span>
                    <a class="read-more" href="{{ route('notes.show', $note->slug) }}">ادامه ←</a>
                  </div>

                </div>

              </article>

            @endforeach

          </div>

          {{-- صفحه‌بندی سفارشی --}}
          @if ($notes->hasPages())

            <nav class="pagination" aria-label="صفحه‌بندی">

              {{-- دکمه قبلی --}}
              @if ($notes->onFirstPage())
                <span style="color:#ccc; cursor:not-allowed;">قبلی</span>
              @else
                <a href="{{ $notes->previousPageUrl() }}">قبلی</a>
              @endif

              {{-- شماره صفحات --}}
              @foreach ($notes->getUrlRange(max(1, $notes->currentPage() - 2), min($notes->lastPage(), $notes->currentPage() + 2)) as $page => $url)

                @if ($page == $notes->currentPage())
                  <span class="current">{{ $page }}</span>
                @else
                  <a href="{{ $url }}">{{ $page }}</a>
                @endif

              @endforeach

              {{-- دکمه بعدی --}}
              @if ($notes->hasMorePages())
                <a href="{{ $notes->nextPageUrl() }}">بعدی ←</a>
              @else
                <span style="color:#ccc; cursor:not-allowed;">بعدی ←</span>
              @endif

            </nav>

          @endif

        @endif

      </div>

      {{-- سایدبار --}}
      <aside class="sidebar custom-notes-sidebar">

        <div class="sidebar-box">
          <h3>{{ $sidebarTitle }}</h3>
          <p>{!! nl2br(e($sidebarText)) !!}</p>
        </div>

        <br>

        <a href="{{ route('home') }}" class="btn btn-outline" style="width: 100%; padding: 10px; font-size: 0.9rem;">
          بازگشت به صفحه اصلی
        </a>

      </aside>

    </div>
  </section>

  {{-- استایل‌های اختصاصی --}}
  <style>

    /* شبکه کارت‌های یادداشت */
    .custom-notes-grid {
        align-items: stretch !important;
    }

    /* کارت یادداشت */
    .custom-note-card {
        display: flex !important;
        flex-direction: column !important;
        height: 100%;
        min-width: 0;
    }

    /* تصویر یادداشت */
    .custom-note-image {
        height: 160px !important;
        min-height: 160px !important;
        display: block !important;
        overflow: hidden;
        flex-shrink: 0;
    }

    .custom-note-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* محتوای کارت */
    .custom-note-card .card-body {
        display: flex !important;
        flex-direction: column !important;
        flex: 1 !important;
        padding: 15px 18px 18px !important;
        background: rgba(255,253,248,.88) !important;
        position: relative;
        z-index: 2;
    }

    /* توضیحات یادداشت */
    .custom-note-card .card-body p {
        margin-bottom: 15px;
    }

    /* تاریخ و دکمه ادامه در پایین کارت */
    .custom-note-card .card-meta {
        margin-top: auto !important;
    }

    /* نسخه تبلت */
    @media (max-width: 900px) {

        .custom-notes-layout {
            display: flex !important;
            flex-direction: column !important;
        }

        .custom-notes-sidebar {
            display: block !important;
            margin-top: 30px;
            width: 100%;
        }

    }

    /* نسخه موبایل */
    @media (max-width: 620px) {

        .custom-notes-grid {
            display: grid !important;
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 12px !important;
            justify-content: center !important;
            align-items: stretch !important;
        }

        .custom-note-card {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            border-radius: 8px !important;
        }

        .custom-note-image {
            height: 120px !important;
            min-height: 120px !important;
        }

        .custom-note-card .card-body {
            padding: 10px 12px 12px !important;
        }

        .custom-note-card h3 {
            font-size: 0.9rem !important;
            line-height: 1.4 !important;
            margin: 5px 0 !important;
        }

        .custom-note-card p {
            font-size: 0.75rem !important;
            line-height: 1.5 !important;
            margin-bottom: 8px !important;
            -webkit-line-clamp: 2 !important;
            display: -webkit-box !important;
            -webkit-box-orient: vertical !important;
            overflow: hidden !important;
        }

        .custom-note-card .card-meta {
            font-size: 0.65rem !important;
            padding-top: 8px !important;
        }

        .custom-note-card .read-more {
            font-size: 0.7rem !important;
        }

    }

  </style>

@endsection