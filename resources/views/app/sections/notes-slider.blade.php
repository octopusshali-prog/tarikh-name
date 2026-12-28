@if($notes->isNotEmpty())
<section class="notes-section">
    <div class="container">
        
        <h1 style="text-align: center; padding-bottom: 50px; padding-top: 20px;">تاریخ‌نامه؛ مرجع مقالات و پژوهش‌های تاریخی</h1>

        <div class="section-heading">
            <div>
                <h2>تازه‌ترین یادداشت‌ها</h2>
                <div class="ornament">❖</div>
            </div>
        </div>

        <div class="notes-slider" id="notesSlider">
            @foreach($notes as $note)
                <div class="note-item">

                    @if($note->image)
                        <a href="{{ route('notes.show', $note->slug) }}" class="note-image">
                            <img src="{{ asset('storage/' . $note->image) }}" alt="{{ $note->title }}">
                        </a>
                    @endif

                    <div class="note-content">

                        <h3 class="note-title">
                            <a href="{{ route('notes.show', $note->slug) }}">
                                {{ $note->title }}
                            </a>
                        </h3>

                        <p class="note-description">
                            {{ $note->excerpt }}
                        </p>

                        <div class="note-footer">
                            <span class="note-date">
                                {{ $note->created_at }}
                            </span>
                            <a href="{{ route('notes.show', $note->slug) }}" class="note-read-more">
                                ادامه ←
                            </a>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        {{-- دکمه همه یادداشت‌ها حالا زیر اسلایدر قرار گرفته --}}
        <div class="notes-all-wrapper">
            <a href="{{ route('notes.index') }}" class="btn btn-outline notes-all-btn">
                همه یادداشت‌ها ←
            </a>
        </div>

    </div>
</section>

<style>
    /* =========================================
       NOTES SLIDER
       ========================================= */
    .notes-section {
        padding-top: 0;
        padding-bottom: 35px;
        overflow: hidden;
    }

    .notes-section .notes-slider {
        display: flex;
        gap: 15px;
        overflow-x: auto;
        padding-bottom: 12px;
        scroll-behavior: smooth;
        -webkit-overflow-scrolling: touch;
        scroll-snap-type: x proximity;
    }

    /* کارت (دسکتاپ) */
    .notes-section .note-item {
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
    .notes-section .note-image {
        display: block;
        width: 100%;
        height: 125px;
        flex-shrink: 0;
        line-height: 0;
    }

    .notes-section .note-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    /* محتوا */
    .notes-section .note-content {
        padding: 13px 15px 14px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    /* عنوان */
    .notes-section .note-title {
        margin: 0 0 6px;
        color: var(--navy);
        font-size: .98rem;
        line-height: 1.6;
        font-weight: 700;
    }

    .notes-section .note-title a {
        color: inherit;
        text-decoration: none;
    }

    /* توضیحات */
    .notes-section .note-description {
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
    .notes-section .note-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-top: auto;
        padding-top: 8px;
        border-top: 1px solid #eadcc2;
    }

    .notes-section .note-date {
        color: var(--muted);
        font-size: .7rem;
        white-space: nowrap;
    }

    .notes-section .note-read-more {
        color: var(--blue);
        font-size: .75rem;
        font-weight: 700;
        white-space: nowrap;
        text-decoration: none;
    }

    /* دکمه زیر اسلایدر */
    .notes-all-wrapper {
        text-align: center;
        margin-top: 25px;
    }

    .notes-all-wrapper .notes-all-btn {
        display: inline-block;
        padding: 10px 24px;
        font-size: 0.9rem;
    }

    /* اسکرول بار */
    .notes-section .notes-slider::-webkit-scrollbar { height: 5px; }
    .notes-section .notes-slider::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
    .notes-section .notes-slider::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 10px; }


    /* =========================================
       MOBILE
       ========================================= */
    @media (max-width: 620px) {
        .notes-section { padding-bottom: 25px; }
        .notes-section .notes-slider { gap: 11px; padding-inline: 3px; margin-inline: -3px; }
        .notes-section .note-item { flex: 0 0 190px; min-width: 190px; max-width: 190px; border-radius: 8px; }
        .notes-section .note-image { height: 105px; }
        .notes-section .note-content { padding: 11px 12px 12px; }
        .notes-section .note-title { font-size: .86rem; line-height: 1.55; margin-bottom: 5px; }
        .notes-section .note-description { font-size: .7rem; line-height: 1.5; }
        .notes-section .note-footer { padding-top: 7px; }
        .notes-section .note-date { font-size: .64rem; }
        .notes-section .note-read-more { font-size: .68rem; }
        
        .notes-all-wrapper { margin-top: 20px; }
        .notes-all-wrapper .notes-all-btn { font-size: .75rem; padding: 8px 16px; }
    }

    /* =========================================
       VERY SMALL PHONES
       ========================================= */
    @media (max-width: 380px) {
        .notes-section .notes-slider { gap: 9px; }
        .notes-section .note-item { flex: 0 0 175px; min-width: 175px; max-width: 175px; }
        .notes-section .note-image { height: 95px; }
        .notes-section .note-content { padding: 10px 11px 11px; }
        .notes-section .note-title { font-size: .82rem; }
        .notes-section .note-description { font-size: .67rem; }
        .notes-section .note-date { font-size: .6rem; }
        .notes-section .note-read-more { font-size: .64rem; }
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const slider = document.getElementById('notesSlider');
        
        if (!slider) return;

        let scrollInterval;
        let isHovered = false;

        const getScrollAmount = () => {
            const firstCard = slider.querySelector('.note-item');
            if (!firstCard) return 265;
            return firstCard.offsetWidth + 15; 
        };

        const autoScroll = () => {
            if (isHovered) return;

            const maxScroll = slider.scrollWidth - slider.clientWidth;
            const isAtEnd = Math.abs(slider.scrollLeft) >= (maxScroll - 10);

            if (isAtEnd) {
                slider.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                slider.scrollBy({ left: -getScrollAmount(), behavior: 'smooth' });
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
            setTimeout(() => { isHovered = false; }, 2000);
        }, { passive: true });
    });
</script>
@endif