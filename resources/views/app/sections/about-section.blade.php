@if($about)
    <section class="section about-section" id="about-section" style="background:linear-gradient(120deg, #082f49, #0b5368); color:#edf5f4; border-block:1px solid var(--gold); position:relative; overflow:hidden;">
        <div class="container intro-grid">
            <div class="quote-panel" style="background:transparent; border-color:rgba(255,255,255,.28); box-shadow:none;">
                @if($about->quote_eyebrow)
                    <span class="eyebrow">{{ $about->quote_eyebrow }}</span>
                @endif
                <h3 style="font-size:1.5rem; margin-top:12px;">{{ $about->quote_title }}</h3>
                <p>{!! nl2br(e($about->quote_text)) !!}</p>
            </div>
            <div class="intro-panel" style="background:rgba(255,253,248,.06); color:#e7f0f2; border-color:rgba(255,255,255,.24); box-shadow:none;">
                <h2 style="color:var(--gold-light);">{{ $about->intro_title }}</h2>
                <p>{!! nl2br(e($about->intro_text_1)) !!}</p>
                <p>{!! nl2br(e($about->intro_text_2)) !!}</p>
            </div>
        </div>
    </section>
@endif