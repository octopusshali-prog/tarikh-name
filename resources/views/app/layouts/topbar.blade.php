{{-- <header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="index.html" aria-label="صفحه اصلی نقش"><span class="brand-mark"><span>✥</span></span><span>نقش</span></a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-label="باز کردن منو">☰ منو</button>
    <nav class="nav" aria-label="منوی اصلی">
      <a class="active" href="index.html">خانه</a>
      <a class="" href="articles.html">مقالات</a>
      <a class="" href="notes.html">یادداشت‌ها</a>
      <a href="index.html#about-section">درباره ما</a>
    </nav>
  </div>
</header> --}}


@if($header ?? false)
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="{{ route('home') }}" aria-label="صفحه اصلی {{ $header->brand_name }}">
      <span class="brand-mark"><span>{{ $header->brand_icon }}</span></span>
      <H1 style="font-size: 25px;">{{ $header->brand_name }}</H1>
    </a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-label="باز کردن منو">☰ منو</button>
    <nav class="nav" aria-label="منوی اصلی">
      @foreach($header->links as $link)
        <a class="{{ request()->is(ltrim($link->url, '/') ?: '/') ? 'active' : '' }}" href="{{ $link->url }}">
          {{ $link->title }}
        </a>
      @endforeach
    </nav>
  </div>
</header>
@endif