@extends('app.layouts.master')

@section('content')

  @php
    $bannerEyebrow = $settings->banner_eyebrow ?? 'حاشیه‌هایی برای اندیشیدن';
    $bannerTitle = $settings->banner_title ?? 'مقالات';
    $bannerDesc = $settings->banner_description ?? 'نوشته‌های بلند، تحلیل‌ها و مقالات تخصصی.';
    $sidebarTitle = $settings->sidebar_title ?? 'مقاله چیست؟';
    $sidebarText = $settings->sidebar_text ?? 'مقاله فضایی برای بررسی عمیق‌تر موضوعات است.';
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

      {{-- بخش اصلی (لیست مقالات) --}}
      <div class="notes-list-area">

        @if($articles->isEmpty())
          <div class="empty-state">هنوز مقاله‌ای منتشر نشده است.</div>
        @else

          <div class="card-grid custom-notes-grid">

            @foreach($articles as $article)

              <article class="article-card custom-note-card" data-searchable>

                {{-- عکس مقاله --}}
                @if($article->image)
                  <a href="{{ route('articles.show', $article->slug) }}" class="card-image custom-note-image">
                    <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}">
                  </a>
                @endif

                {{-- محتوای کارت --}}
                <div class="card-body">

                  <h3>
                    <a href="{{ route('articles.show', $article->slug) }}" style="color: inherit; text-decoration: none;">
                      {{ $article->title }}
                    </a>
                  </h3>

                  {{-- نمایش حداکثر 150 کاراکتر از توضیحات --}}
                  <p>{{ \Illuminate\Support\Str::limit($article->excerpt, 150, '...') }}</p>

                  <div class="card-meta">
                    <span>{{ $article->created_at }}</span>
                    <a class="read-more" href="{{ route('articles.show', $article->slug) }}">ادامه ←</a>
                  </div>

                </div>
              </article>

            @endforeach

          </div>

          {{-- صفحه‌بندی سفارشی --}}
          @if ($articles->hasPages())

            <nav class="pagination" aria-label="صفحه‌بندی">

              {{-- دکمه قبلی --}}
              @if ($articles->onFirstPage())
                <span style="color:#ccc; cursor:not-allowed;">قبلی</span>
              @else
                <a href="{{ $articles->previousPageUrl() }}">قبلی</a>
              @endif

              {{-- شماره صفحات --}}
              @foreach ($articles->getUrlRange(max(1, $articles->currentPage() - 2), min($articles->lastPage(), $articles->currentPage() + 2)) as $page => $url)

                @if ($page == $articles->currentPage())
                  <span class="current">{{ $page }}</span>
                @else
                  <a href="{{ $url }}">{{ $page }}</a>
                @endif

              @endforeach

              {{-- دکمه بعدی --}}
              @if ($articles->hasMorePages())
                <a href="{{ $articles->nextPageUrl() }}">بعدی ←</a>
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

    /* شبکه کارت‌های مقالات */
    .custom-notes-grid {
        align-items: stretch !important;
    }

    /* کارت مقاله */
    .custom-note-card {
        display: flex !important;
        flex-direction: column !important;
        height: 100%;
        min-width: 0;
    }

    /* تصویر مقاله */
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

    /* توضیحات مقاله */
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
