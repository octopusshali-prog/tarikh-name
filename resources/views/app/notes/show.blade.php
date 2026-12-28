@extends('app.layouts.master')

@section('content')

  <section class="section" style="padding-top: 40px;">
    <div class="container content-layout">
      
      <article class="article-detail">
        
        {{-- بخش عکس --}}
        <div class="article-detail-cover">
          @if($note->image)
            <img src="{{ asset('storage/' . $note->image) }}" alt="{{ $note->title }}">
          @else
            <div class="card-placeholder" style="font-size: 5rem; color: var(--gold-light);">✥</div>
          @endif
        </div>

        <div class="article-detail-content">
          <h1>{{ $note->title }}</h1>
          
          <div class="article-meta">
            <span>▦ {{ $note->created_at }}</span>
          </div>
          
          <div class="article-body note-full-text">   
            {!! nl2br(e($note->content)) !!}
          </div>
          
          <div style="margin-top:28px">
            <a class="btn" href="{{ route('notes.index') }}">← بازگشت به یادداشت‌ها</a>
          </div>

          @include('app.comments.section', [
            'content' => $note,
            'comments' => $comments,
            'storeRoute' => route('notes.comments.store', $note->slug),
          ])
        </div>
        
      </article>

      {{-- سایدبار --}}
      <aside class="sidebar">
        <div class="sidebar-box">
          <h3>دسترسی سریع</h3>
          <p>
            <a class="read-more" href="{{ route('notes.index') }}">
              مشاهده همه یادداشت‌ها ←
            </a>
          </p>
          <p>
            <a class="read-more" href="{{ route('articles.index') }}">
              خواندن مقالات ←
            </a>
          </p>
                    <p><a class="read-more" href="{{ route('home') }}">بازگشت به صفحه اصلی ←</a></p>
        </div>
      </aside>

    </div>
  </section>

  <style>
    /* استایل برای شکستن خودکار کلمات طولانی و رعایت اینترها */
    .note-full-text {
      word-wrap: break-word !important; /* شکستن کلمات طولانی */
      overflow-wrap: break-word !important;
      white-space: normal !important; /* اجازه شکستن خطوط */
      line-height: 2.2 !important;
      text-align: justify !important; /* تراز کردن متن برای زیبایی */
    }

    /* ریسپانسیو برای گوشی */
    @media (max-width: 900px) {
      .content-layout {
          display: flex !important;
          flex-direction: column !important;
      }
      .article-detail {
          width: 100%;
      }
      .sidebar {
          width: 100%;
          display: block !important;
          margin-top: 30px;
      }
    }

    @media (max-width: 620px) {
      .article-detail-cover {
          height: 200px !important;
      }
      .article-detail-content h1 {
          font-size: 1.4rem !important;
      }
    }
  </style>

@endsection