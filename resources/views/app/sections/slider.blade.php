@if($sliders->isNotEmpty())

    {{-- استایل Swiper --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <style>
        .hero-swiper {
            position: relative;
            min-height: 430px;
            overflow: hidden;
        }
        .hero-swiper .swiper-slide {
            min-height: 430px;
            height: auto;
        }
        .hero-swiper .hero {
            min-height: 430px;
            height: 100%;
        }
        .hero-swiper .swiper-pagination {
            bottom: 20px !important;
            z-index: 10;
        }
        .hero-swiper .swiper-pagination-bullet {
            background: rgba(255,255,255,.6);
            opacity: 1;
            width: 10px;
            height: 10px;
            transition: all .3s ease;
        }
        .hero-swiper .swiper-pagination-bullet-active {
            background: var(--gold, #d7ad62);
            width: 28px;
            border-radius: 6px;
        }
        .hero-swiper .swiper-button-next,
        .hero-swiper .swiper-button-prev {
            color: var(--gold-light, #f1d9a8);
            background: rgba(8,47,73,.55);
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 1px solid rgba(215,173,98,.6);
            z-index: 10;
            transition: all .3s ease;
        }
        .hero-swiper .swiper-button-next::after,
        .hero-swiper .swiper-button-prev::after {
            font-size: 16px;
            font-weight: bold;
        }
        .hero-swiper .swiper-button-next:hover,
        .hero-swiper .swiper-button-prev:hover {
            background: rgba(215,173,98,.85);
            color: #062438;
        }
        @media (max-width: 620px) {
            .hero-swiper .swiper-button-next,
            .hero-swiper .swiper-button-prev {
                width: 34px;
                height: 34px;
            }
            .hero-swiper .swiper-button-next::after,
            .hero-swiper .swiper-button-prev::after {
                font-size: 13px;
            }
        }
    </style>

    <div class="swiper hero-swiper">
        <div class="swiper-wrapper">
            @foreach($sliders as $slider)
                <div class="swiper-slide">
                    <section class="hero" style="background-image:
                        linear-gradient(90deg, rgba(5,34,53,.10) 0%, rgba(5,34,53,.60) 42%, rgba(5,34,53,.97) 100%),
                        url('{{ asset('storage/' . $slider->image) }}');
                    ">
                        <div class="container">
                            <div class="hero-content">
                                @if($slider->eyebrow)
                                    <span class="eyebrow">{{ $slider->eyebrow }}</span>
                                @endif

                                <h1>{{ $slider->title }}</h1>

                                @if($slider->subtitle)
                                    <p>{{ $slider->subtitle }}</p>
                                @endif
                            </div>
                        </div>
                    </section>
                </div>
            @endforeach
        </div>

        {{-- دکمه‌های ناوبری --}}
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>

        {{-- نقاط پایین --}}
        <div class="swiper-pagination"></div>
    </div>

    {{-- اسکریپت Swiper --}}
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sliderCount = document.querySelectorAll('.hero-swiper .swiper-slide').length;

            new Swiper('.hero-swiper', {
                loop: sliderCount > 1,
                speed: 700,
                effect: 'fade',
                fadeEffect: { crossFade: true },
                autoplay: sliderCount > 1 ? {
                    delay: 5000,
                    disableOnInteraction: false,
                } : false,
                pagination: {
                    el: '.hero-swiper .swiper-pagination',
                    clickable: true,
                },
                navigation: sliderCount > 1 ? {
                    nextEl: '.hero-swiper .swiper-button-next',
                    prevEl: '.hero-swiper .swiper-button-prev',
                } : false,
                keyboard: { enabled: true },
            });
        });
    </script>

@else
    {{-- اسلاید پیش‌فرض اگر دیتابیس خالی بود --}}
    <section class="hero" style="background-image:
        linear-gradient(90deg, rgba(5,34,53,.10) 0%, rgba(5,34,53,.60) 42%, rgba(5,34,53,.97) 100%),
        url('{{ asset('app/images/hero-architecture.jpg') }}');
    ">
        <div class="container">
            <div class="hero-content">
                <span class="eyebrow">از دل فرهنگ، برای امروز</span>
                <h1>روایتی از گذشته،<br>الهام برای امروز</h1>
                <p>مقاله‌ها و یادداشت‌هایی برای شناخت فرهنگ، هنر و تاریخ ایران؛ در فضایی الهام‌گرفته از کاشی‌کاری فیروزه‌ای و شکوه معماری ایرانی.</p>
            </div>
        </div>
    </section>
@endif