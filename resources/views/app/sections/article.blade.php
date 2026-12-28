@if($articles->isNotEmpty())
<section class="articles-section">
    <div class="container">

        <div class="section-heading">
            <div>
                <h2>تازه‌ترین مقالات</h2>
                <div class="ornament">❖</div>
            </div>
        </div>

        <div class="articles-slider" id="articlesSlider">
            @foreach($articles as $article)
                <div class="article-item">

                    @if($article->image)
                        <a href="{{ route('articles.show', $article->slug) }}" class="article-image">
                            <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}">
                        </a>
                    @else
                        <a href="{{ route('articles.show', $article->slug) }}"
                           class="article-image article-image-placeholder">
                            ✥
                        </a>
                    @endif

                    <div class="article-content">

                        <h3 class="article-title">
                            <a href="{{ route('articles.show', $article->slug) }}">
                                {{ $article->title }}
                            </a>
                        </h3>

                        <p class="article-description">
                            {{ $article->excerpt }}
                        </p>

                        <div class="article-footer">
                            <span class="article-date">
                                {{ $article->created_at }}
                            </span>

                            <a href="{{ route('articles.show', $article->slug) }}"
                               class="article-read-more">
                                ادامه ←
                            </a>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        {{-- دکمه همه مقالات زیر اسلایدر --}}
        <div class="articles-all-wrapper">
            <a href="{{ route('articles.index') }}"
               class="btn btn-outline articles-all-btn">
                همه مقالات ←
            </a>
        </div>

    </div>
</section>

<style>
    /* =========================================
       ARTICLES SLIDER
       ========================================= */

    .articles-section {
        padding-top: 0;
        padding-bottom: 35px;
        overflow: hidden;
    }

    .articles-section .articles-slider {
        display: flex;
        gap: 15px;
        overflow-x: auto;
        padding-bottom: 12px;
        scroll-behavior: smooth;
        -webkit-overflow-scrolling: touch;
        scroll-snap-type: x proximity;
    }

    /* کارت مقاله */
    .articles-section .article-item {
        flex: 0 0 250px;
        min-width: 250px;
        max-width: 250px;
        background: rgba(255, 253, 248, .88);
        border: 1px solid var(--border);
        border-radius: 9px;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(8, 47, 73, .06);
        display: flex;
        flex-direction: column;
        scroll-snap-align: start;
    }

    /* عکس */
    .articles-section .article-image {
        display: block;
        width: 100%;
        height: 125px;
        flex-shrink: 0;
        line-height: 0;
        overflow: hidden;
        background: linear-gradient(135deg, var(--navy), var(--turquoise));
    }

    .articles-section .article-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    /* جایگزین وقتی مقاله عکس ندارد */
    .articles-section .article-image-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--gold-light);
        font-size: 2rem;
        text-decoration: none;
        line-height: normal;
    }

    /* محتوای کارت */
    .articles-section .article-content {
        padding: 13px 15px 14px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    /* عنوان */
    .articles-section .article-title {
        margin: 0 0 6px;
        color: var(--navy);
        font-size: .98rem;
        line-height: 1.6;
        font-weight: 700;
    }

    .articles-section .article-title a {
        color: inherit;
        text-decoration: none;
    }

    /* توضیحات */
    .articles-section .article-description {
        margin: 0;
        color: var(--muted);
        font-size: .78rem;
        line-height: 1.55;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* پایین کارت */
    .articles-section .article-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-top: auto;
        padding-top: 8px;
        border-top: 1px solid #eadcc2;
    }

    .articles-section .article-date {
        color: var(--muted);
        font-size: .7rem;
        white-space: nowrap;
    }

    .articles-section .article-read-more {
        color: var(--blue);
        font-size: .75rem;
        font-weight: 700;
        white-space: nowrap;
        text-decoration: none;
    }

    .articles-section .article-read-more:hover {
        color: var(--turquoise);
    }

    /* دکمه زیر اسلایدر */
    .articles-all-wrapper {
        text-align: center;
        margin-top: 25px;
    }

    .articles-all-wrapper .articles-all-btn {
        display: inline-block;
        padding: 10px 24px;
        font-size: 0.9rem;
    }

    /* اسکرول بار */
    .articles-section .articles-slider::-webkit-scrollbar {
        height: 5px;
    }

    .articles-section .articles-slider::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .articles-section .articles-slider::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 10px;
    }


    /* =========================================
       MOBILE
       ========================================= */

    @media (max-width: 620px) {

        .articles-section {
            padding-bottom: 25px;
        }

        .articles-section .articles-slider {
            gap: 11px;
            padding-inline: 3px;
            margin-inline: -3px;
        }

        .articles-section .article-item {
            flex: 0 0 190px;
            min-width: 190px;
            max-width: 190px;
            border-radius: 8px;
        }

        .articles-section .article-image {
            height: 105px;
        }

        .articles-section .article-content {
            padding: 11px 12px 12px;
        }

        .articles-section .article-title {
            font-size: .86rem;
            line-height: 1.55;
            margin-bottom: 5px;
        }

        .articles-section .article-description {
            font-size: .7rem;
            line-height: 1.5;
        }

        .articles-section .article-footer {
            padding-top: 7px;
        }

        .articles-section .article-date {
            font-size: .64rem;
        }

        .articles-section .article-read-more {
            font-size: .68rem;
        }

        .articles-all-wrapper {
            margin-top: 20px;
        }

        .articles-all-wrapper .articles-all-btn {
            font-size: .75rem;
            padding: 8px 16px;
        }
    }


    /* =========================================
       VERY SMALL PHONES
       ========================================= */

    @media (max-width: 380px) {

        .articles-section .articles-slider {
            gap: 9px;
        }

        .articles-section .article-item {
            flex: 0 0 175px;
            min-width: 175px;
            max-width: 175px;
        }

        .articles-section .article-image {
            height: 95px;
        }

        .articles-section .article-content {
            padding: 10px 11px 11px;
        }

        .articles-section .article-title {
            font-size: .82rem;
        }

        .articles-section .article-description {
            font-size: .67rem;
        }

        .articles-section .article-date {
            font-size: .6rem;
        }

        .articles-section .article-read-more {
            font-size: .64rem;
        }
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function () {

        const slider = document.getElementById('articlesSlider');

        if (!slider) return;

        let scrollInterval;
        let isHovered = false;

        const getScrollAmount = () => {

            const firstCard = slider.querySelector('.article-item');

            if (!firstCard) return 265;

            return firstCard.offsetWidth + 15;
        };

        const autoScroll = () => {

            if (isHovered) return;

            const maxScroll = slider.scrollWidth - slider.clientWidth;

            const isAtEnd =
                Math.abs(slider.scrollLeft) >= (maxScroll - 10);

            if (isAtEnd) {

                slider.scrollTo({
                    left: 0,
                    behavior: 'smooth'
                });

            } else {

                slider.scrollBy({
                    left: -getScrollAmount(),
                    behavior: 'smooth'
                });

            }
        };

        const startScrolling = () => {
            scrollInterval = setInterval(autoScroll, 3000);
        };

        startScrolling();

        slider.addEventListener('mouseenter', () => {
            isHovered = true;
        });

        slider.addEventListener('mouseleave', () => {
            isHovered = false;
        });

        slider.addEventListener('touchstart', () => {
            isHovered = true;
        }, { passive: true });

        slider.addEventListener('touchend', () => {

            setTimeout(() => {
                isHovered = false;
            }, 2000);

        }, { passive: true });

    });
</script>
@endif
