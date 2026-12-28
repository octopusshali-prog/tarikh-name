<!DOCTYPE html>
<html lang="en">
@include('panel.layouts.header')
<body class="vertical-layout">
<!-- Start Containerbar -->
<div id="containerbar">
    <!-- Start Leftbar -->
    <div class="leftbar">
        @include('panel.layouts.sidebar')
    </div>
    <!-- End Leftbar -->
    <!-- Start Rightbar -->
    <div class="rightbar">
        @include('panel.layouts.topbar')
        <!-- Start Contentbar -->
        <div class="contentbar">
            @yield('content')
        </div>
        <!-- End Contentbar -->
       {{-- @include('panel.layouts.footer') --}}
    </div>
    <!-- End Rightbar -->
</div>
<!-- End Containerbar -->
<!-- Start js -->
<script src="{{ asset('panel/assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('panel/assets/js/popper.min.js') }}"></script>
<script src="{{ asset('panel/assets/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('panel/assets/js/modernizr.min.js') }}"></script>
<script src="{{ asset('panel/assets/js/detect.js') }}"></script>
<script src="{{ asset('panel/assets/js/jquery.slimscroll.js') }}"></script>
<script src="{{ asset('panel/assets/js/vertical-menu.js') }}"></script>
<!-- Switchery js -->
<script src="{{ asset('panel/assets/plugins/switchery/switchery.min.js') }}"></script>
<!-- Apex js -->
<script src="{{ asset('panel/assets/plugins/apexcharts/apexcharts.min.js') }}"></script>
<script src="{{ asset('panel/assets/plugins/apexcharts/irregular-data-series.js') }}"></script>
<!-- Slick js -->
<script src="{{ asset('panel/assets/plugins/slick/slick.min.js') }}"></script>
<!-- Custom Dashboard js -->
<script src="{{ asset('panel/assets/js/custom/custom-dashboard.js') }}"></script>
<!-- Core js -->
<script src="{{ asset('panel/assets/js/core.js') }}"></script>
<!-- End js -->
</body>

</html>
