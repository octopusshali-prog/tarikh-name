@extends('app.layouts.master')

@section('content')

  <section class="section" style="padding-top: 40px;">
    <div class="container content-layout">
      
      <article class="article-detail">
        
        <div class="article-detail-cover">
          @if($article->image)
            <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}">
          @else
            <div class="card-placeholder" style="font-size: 5rem; color: var(--gold-light);">✥</div>
          @endif
        </div>

        <div class="article-detail-content">
          <h1>{{ $article->title }}</h1>
          
          <div class="article-meta">
            <span>▦ {{ $article->created_at }}</span>
          </div>
          
          <div class="article-body note-full-text">   
            {!! nl2br(e($article->content)) !!}
          </div>
          
          <div style="margin-top:28px">
            <a class="btn" href="{{ route('articles.index') }}">← بازگشت به مقالات</a>
          </div>

          @include('app.comments.section', [
            'content' => $article,
            'comments' => $comments,
            'storeRoute' => route('articles.comments.store', $article->slug),
          ])
        </div>
        
      </article>

      <aside class="sidebar">
        <div class="sidebar-box">
          <h3>دسترسی سریع</h3>
          <p><a class="read-more" href="{{ route('articles.index') }}">مشاهده همه مقالات ←</a></p>
          <p><a class="read-more" href="{{ route('notes.index') }}">خواندن یادداشت‌ها ←</a></p>
          <p><a class="read-more" href="{{ route('home') }}">بازگشت به صفحه اصلی ←</a></p>
        </div>
      </aside>

    </div>
  </section>

  <style>
    .note-full-text { word-wrap: break-word !important; overflow-wrap: break-word !important; white-space: normal !important; line-height: 2.2 !important; text-align: justify !important; }
    @media (max-width: 900px) {
      .content-layout { display: flex !important; flex-direction: column !important; }
      .article-detail { width: 100%; }
      .sidebar { width: 100%; display: block !important; margin-top: 30px; }
    }
    @media (max-width: 620px) {
      .article-detail-cover { height: 200px !important; }
      .article-detail-content h1 { font-size: 1.4rem !important; }
    }
  </style>

@endsection