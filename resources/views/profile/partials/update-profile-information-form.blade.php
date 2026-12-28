<section>
    <header>
        <h2 class="card-title mb-0">اطلاعات پروفایل</h2>
        <p class="text-muted mt-2">اطلاعات حساب خود را به‌روزرسانی کنید.</p>
    </header>

    <form id="update-profile-form" method="POST" action="{{ route('profile.update') }}" class="mt-4">
        @csrf
        @method('PATCH')

        <div class="form-group">
            <label for="name" class="form-label">نام</label>

            <input
                id="name"
                name="name"
                type="text"
                class="form-control"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
            >

            <span class="text-danger mt-2 d-block error-name"></span>
        </div>


        <div class="form-group mt-3">
            <label for="email" class="form-label">ایمیل</label>

            <input
                id="email"
                name="email"
                type="email"
                class="form-control"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="email"
            >

            <span class="text-danger mt-2 d-block error-email"></span>
        </div>


        <div class="mt-4">

            <button type="submit" class="btn btn-primary-rgba">
                ذخیره تغییرات
            </button>

        </div>

    </form>
</section>