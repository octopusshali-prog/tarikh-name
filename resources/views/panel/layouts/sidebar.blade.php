<!-- Start Sidebar -->
<div class="sidebar">
    <!-- Start Logobar -->
    <div class="logobar">
<span class="brand-mark"><span>✥</span></span>
    </div>
    <!-- End Logobar -->

    <!-- Start Navigationbar -->
    <div class="navigationbar">
        <ul class="vertical-menu">

            <!-- پروفایل (owner + admin) -->
            <li>
                <a href="{{ route('profile.edit') }}">
                    <i class="fa fa-user"></i>
                    <span>پروفایل</span>
                </a>
            </li>
<li>
    <a href="{{ route('panel.seo-settings.index') }}">
        <i class="fa fa-search"></i>
        <span>تنظیمات SEO</span>
    </a>
</li>
<li>
    <a href="{{ route('panel.header.index') }}">
        <i class="fa fa-bars"></i>
        <span>تنظیمات هدر</span>
    </a>
</li>

  <li>
    <a href="{{ route('panel.sliders.index') }}">
        <i class="fa fa-user"></i>
        <span>اسلایدر</span>
    </a>
</li>

<li>
    <a href="{{ route('panel.intro.index') }}">
        <i class="fa fa-info-circle"></i>
        <span>معرفی</span>
    </a>
</li>

<li>
    <a href="{{ route('panel.about.index') }}">
        <i class="fa fa-info-circle"></i>
        <span>درباره ما</span>
    </a>
</li>

<li>
    <a href="{{ route('panel.note-settings.index') }}">
        <i class="fa fa-cog"></i>
        <span>تنظیمات یادداشت</span>
    </a>
</li>
<li>
    <a href="{{ route('panel.notes.index') }}">
        <i class="fa fa-sticky-note"></i>
        <span>یادداشت‌ها</span>
    </a>
</li>

<li>
    <a href="{{ route('panel.article-settings.index') }}">
        <i class="fa fa-cog"></i>
        <span>تنظیمات مقاله</span>
    </a>
</li>
<li>
    <a href="{{ route('panel.articles.index') }}">
        <i class="fa fa-file-text"></i>
        <span>مقالات</span>
    </a>
</li>

<li>
    <a href="{{ route('panel.footer.index') }}">
        <i class="fa fa-cog"></i>
        <span>تنظیمات فوتر</span>
    </a>
</li>
            <!-- Logout -->
            <li>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>

                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fa fa-sign-out"></i>
                    <span>خروج</span>
                </a>
            </li>

        </ul>
    </div>
    <!-- End Navigationbar -->
</div>
<!-- End Sidebar -->
