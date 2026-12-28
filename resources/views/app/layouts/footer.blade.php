@if($footer)
<footer class="site-footer" id="about">
  <div class="container footer-grid">

   {{-- ستون ۱: تصویر + نام + معرفی کوتاه --}}
    <section class="footer-brand-section">

      @if($footer->name)
          <h3 class="footer-brand-name">
              {{ $footer->name }}
          </h3>
      @endif
        @if($footer->image)
            <div class="footer-brand-image">
                <img
                    src="{{ asset('storage/' . $footer->image) }}"
                    alt="{{ $footer->name }}"
                    loading="lazy"
                >
            </div>
        @endif


        @if($footer->description)
            <p class="footer-brand-text">
                {!! nl2br(e($footer->description)) !!}
            </p>
        @endif

    </section>

    {{-- ستون ۲: دسترسی سریع --}}
    @if($footer->links->isNotEmpty())
    <section>
      <h3>{{ $footer->links_title }}</h3>
      <ul class="footer-links">
        @foreach($footer->links as $link)
          <li><a href="{{ $link->url }}">{{ $link->title }}</a></li>
        @endforeach
      </ul>
    </section>
    @endif

    {{-- ستون ۳: تماس با ما --}}
    <section>
      <h3>{{ $footer->contact_title }}</h3>
      <ul class="footer-contact">
        @if($footer->email)
          <li>
            <span>ایمیل:</span>
            <a href="mailto:{{ $footer->email }}">{{ $footer->email }}</a>
          </li>
        @endif
        @if($footer->phone)
          <li>
            <span>تلفن:</span>
            <a href="tel:{{ $footer->phone }}">{{ $footer->phone }}</a>
          </li>
        @endif
      </ul>
    </section>

  </div>
</footer>
<style>
  .footer-brand-image img {
    width: 150px;
    height: 200px;
    object-fit: cover;
    object-position: center;
    border-radius: 10px;
    display: block;
}
</style>
@endif