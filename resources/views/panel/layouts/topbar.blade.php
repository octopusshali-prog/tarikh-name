<!-- Start Topbar Mobile -->
<div class="topbar-mobile">
    <div class="row align-items-center">
        <div class="col-md-12">
            <div class="mobile-logobar">
<span class="brand-mark"><span>✥</span></span>
            </div>
            <div class="mobile-togglebar">
                <ul class="list-inline mb-0">
                    <li class="list-inline-item">
                        <div class="menubar">
                            <a class="menu-hamburger" href="javascript:void();">
                                <img src="{{ asset('panel/assets/images/svg-icon/collapse.svg') }}" class="img-fluid menu-hamburger-collapse" alt="collapse">
                                <img src="{{ asset('panel/assets/images/svg-icon/close.svg') }}" class="img-fluid menu-hamburger-close" alt="close">
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Start Topbar -->
<div class="topbar">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-12">
                <div class="topbar-wrapper d-flex justify-content-between align-items-center">

                    <!-- سمت راست: دکمه همبرگری -->
                    <div class="togglebar">
                        <ul class="list-inline mb-0 d-flex align-items-center">
                            <li class="list-inline-item">
                                <div class="menubar">
                                    <a class="menu-hamburger" href="javascript:void();">
                                        <img src="{{ asset('panel/assets/images/svg-icon/collapse.svg') }}" class="img-fluid menu-hamburger-collapse" alt="collapse">
                                        <img src="{{ asset('panel/assets/images/svg-icon/close.svg') }}" class="img-fluid menu-hamburger-close" alt="close">
                                    </a>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <!-- سمت چپ: اطلاعات کاربر -->
                    @auth
                        <div class="infobar">
                            <div class="user-profile-wrapper d-flex align-items-center">

                                <!-- بخش متنی -->
                                <div class="user-details text-end me-3">
                                    <h6 class="mb-0 text-dark fw-bold font-14">
                                        {{ auth()->user()->name }}
                                    </h6>

                                    <span class="user-role-badge">
                                        @switch(auth()->user()->role)
                                            @case('owner')
                                                مالک سیستم
                                                @break

                                            @case('admin')
                                                ادمین
                                                @break

                                            @case('customer')
                                                کاربر
                                                @break

                                            @default
                                                کاربر
                                        @endswitch
                                    </span>
                                </div>

                                <!-- آواتار -->
                                <div class="user-avatar-circle">
                                    @if(auth()->user()->avatar)
                                        <img src="{{ asset('storage/'.auth()->user()->avatar) }}" alt="user">
                                    @else
                                        <span class="avatar-initials">
                                            {{ mb_substr(auth()->user()->first_name, 0, 1) }}
                                        </span>
                                    @endif
                                </div>

                            </div>
                        </div>
                    @endauth

                </div>
            </div>
        </div>
    </div>
</div>

<br><br><br>

<style>

    .topbar {
        padding: 10px 20px;
        background: #ffffff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        border-bottom: 1px solid #f1f1f1;
    }

    .topbar-wrapper {
        min-height: 50px;
    }

    .user-profile-wrapper {
        padding: 5px 10px;
        border-radius: 50px;
        transition: background 0.3s ease;
        cursor: pointer;
    }

    .user-profile-wrapper:hover {
        background: #f8f9fa;
    }

    .user-details {
        line-height: 1.2;
    }

    .user-role-badge {
        font-size: 10px;
        background: #eef2f7;
        color: #5c677d;
        padding: 2px 8px;
        border-radius: 10px;
        font-weight: 600;
        text-transform: uppercase;
        display: inline-block;
        margin-top: 2px;
    }

    .user-avatar-circle {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: linear-gradient(45deg, #4c7cf3, #2159e3);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: bold;
        overflow: hidden;
        border: 2px solid #fff;
        box-shadow: 0 3px 10px rgba(76, 124, 243, 0.2);
        margin-right: 12px;
    }

    .user-avatar-circle img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .avatar-initials {
        font-size: 16px;
        letter-spacing: 1px;
    }

    [dir="rtl"] .me-3 {
        margin-left: 1rem !important;
        margin-right: 0 !important;
    }

</style>
