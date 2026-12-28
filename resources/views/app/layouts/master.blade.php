<!doctype html>
<html lang="fa" dir="rtl">
@include('app.layouts.header')
<body>
@include('app.layouts.topbar')
<main>
 @yield('content')
</main>
@include('app.layouts.footer')
</body>
</html>