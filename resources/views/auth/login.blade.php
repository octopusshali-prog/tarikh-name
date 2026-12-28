<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="admin, admin panel, admin template, admin dashboard, responsive, bootstrap 4">
    <meta name="author" content="Themesbox">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>{{ __('tarikh-name - Login') }}</title>

    <link rel="shortcut icon" href="{{ asset('panel/assets/images/favicon.ico') }}">

    <link href="{{ asset('panel/assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('panel/assets/css/icons.css') }}" rel="stylesheet">
    <link href="{{ asset('panel/assets/css/style.css') }}" rel="stylesheet">
</head>

<body class="vertical-layout">

<div id="containerbar" class="containerbar authenticate-bg">
    <div class="container">
        <div class="auth-box login-box">

            <div class="row no-gutters align-items-center justify-content-center">

                <div class="col-md-6 col-lg-5">

                    <div class="auth-box-right">
                        <div class="card">
                            <div class="card-body">

                                <form method="POST" action="{{ route('login') }}">
                                    @csrf

                                    <h4 class="text-primary my-4">{{ __('ورود') }}</h4>

                                    <!-- Session Status -->
                                    <x-auth-session-status class="mb-4" :status="session('status')" />

                                    <!-- Email -->
                                    <div class="form-group">
                                        <input type="email"
                                               class="form-control"
                                               name="email"
                                               placeholder="ایمیل"
                                               value="{{ old('email') }}"
                                               required
                                               autofocus
                                               autocomplete="username">
                                        <x-input-error :messages="$errors->get('email')" class="mt-2"/>
                                    </div>

                                    <!-- Password -->
                                    <div class="form-group">
                                        <input type="password"
                                               class="form-control"
                                               name="password"
                                               placeholder="رمز عبور"
                                               required
                                               autocomplete="current-password">
                                        <x-input-error :messages="$errors->get('password')" class="mt-2"/>
                                    </div>

                                    <!-- Remember -->
                                    <div class="form-row mb-3">
                                        <div class="col-sm-6">
                                            <div class="custom-control custom-checkbox text-right">
                                                <input type="checkbox"
                                                       class="custom-control-input"
                                                       id="remember_me"
                                                       name="remember">
                                                <label class="custom-control-label font-14" for="remember_me">
                                                    مرا به خاطر بسپار
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <button type="submit"
                                            class="btn btn-success btn-lg btn-block font-18">
                                        ورود
                                    </button>

                                </form>

                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</div>

<script src="{{ asset('panel/assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('panel/assets/js/popper.min.js') }}"></script>
<script src="{{ asset('panel/assets/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('panel/assets/js/modernizr.min.js') }}"></script>
<script src="{{ asset('panel/assets/js/detect.js') }}"></script>
<script src="{{ asset('panel/assets/js/jquery.slimscroll.js') }}"></script>

</body>
</html>