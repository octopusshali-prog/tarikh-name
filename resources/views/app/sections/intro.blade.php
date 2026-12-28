  {{-- <section class="section">
    <div class="container intro-grid">
      <div class="intro-panel">
        <h2>به خانه‌ی واژه‌ها خوش آمدید</h2>
        <p>«نقش» فضایی برای گردآوری و انتشار مقاله‌ها، یادداشت‌ها و ایده‌هایی درباره فرهنگ، هنر، تاریخ و اندیشه ایرانی است. ما تلاش می‌کنیم میراث ارزشمند گذشته را با نگاهی امروزی روایت کنیم؛ از معماری و نقش‌مایه‌های سنتی تا تجربه‌ها و پرسش‌هایی که زندگی امروز را شکل می‌دهند. هدف ما فراهم کردن محیطی آرام، خوانا و قابل اعتماد برای مطالعه، یادگیری و ثبت اندیشه‌هاست.</p>
      </div>
      <aside class="quote-panel">
        <h3>اندیشه، میراثی برای فردا</h3>
        <p>هر نوشته می‌تواند پنجره‌ای باشد به سوی دانستن؛ هر یادداشت، نشانی از مسیری که ذهن پیموده است.</p>
      </aside>
    </div>
  </section>
   --}}

   @if($intro)
    <section class="section">
        <div class="container intro-grid">
            <div class="intro-panel">
                <h2>{{ $intro->intro_title }}</h2>
                <p>{!! nl2br(e($intro->intro_text)) !!}</p>
            </div>
            <aside class="quote-panel">
                <h3>{{ $intro->quote_title }}</h3>
                <p>{!! nl2br(e($intro->quote_text)) !!}</p>
            </aside>
        </div>
    </section>
@endif