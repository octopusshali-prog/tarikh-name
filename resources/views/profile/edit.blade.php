@extends('panel.layouts.master')
@section('content')

    <div class="container-fluid content-wrapper">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <div class="contentbar">
            <div class="row">
                <div class="col-lg-12">

                    @if (auth()->user()->isOwner())
                        <div class="card mb-4">

                            <div class="card-header" data-toggle="collapse" data-target="#registerCollapse">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="card-title mb-0">ثبت ادمین جدید</h5>
                                    <i class="feather icon-chevron-down"></i>
                                </div>
                            </div>

                            <div class="card-body collapse show" id="registerCollapse">

                                <form id="register-admin-form" method="POST" action="{{ route('profile.store') }}">
                                    @csrf

                                    <div class="row">

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>نام</label>
                                                <input type="text" name="name" class="form-control" required>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>ایمیل</label>
                                                <input type="email" name="email" class="form-control" required>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>رمز عبور</label>
                                                <input type="password" name="password" class="form-control" required>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>تکرار رمز عبور</label>
                                                <input type="password" name="password_confirmation" class="form-control" required>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>وضعیت</label>
                                                <select name="is_active" class="form-select">
                                                    <option value="1">فعال</option>
                                                    <option value="0">غیرفعال</option>
                                                </select>
                                            </div>
                                        </div>

                                    </div>

                                    <button class="btn btn-primary-rgba">
                                        ثبت ادمین
                                    </button>

                                </form>

                            </div>
                        </div>
                    @endif



                    @if (auth()->user()->isOwner())
                        <div class="card mb-4">

                            <div class="card-header" data-toggle="collapse" data-target="#usersCollapse">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="card-title mb-0">مدیریت ادمین ها</h5>
                                    <i class="feather icon-chevron-down"></i>
                                </div>
                            </div>

                            <div class="card-body collapse show" id="usersCollapse">

                                <div class="table-responsive">

                                    <table class="table table-borderless">

                                        <thead>
                                        <tr style="border-bottom:1px solid #ebebeb">
                                            <th>نام</th>
                                            <th>ایمیل</th>
                                            <th>نقش</th>
                                            <th>وضعیت</th>
                                            <th>تغییر وضعیت</th>
                                            <th>حذف</th>
                                        </tr>
                                        </thead>

                                        <tbody>

                                        @forelse ($users as $user)

                                            <tr id="user-row-{{ $user->id }}">

                                                <td>{{ $user->name }}</td>

                                                <td>{{ $user->email }}</td>

                                                <td>
                                                    @switch($user->role)
                                                        @case('owner') صاحب @break
                                                        @case('admin') ادمین @break
                                                        @default نامشخص
                                                    @endswitch
                                                </td>

                                                <td>
                                                    <span class="badge {{ $user->is_active ? 'bg-success':'bg-danger' }}">
                                                        {{ $user->is_active ? 'فعال':'غیرفعال' }}
                                                    </span>
                                                </td>

                                                <td>
                                                    @if(!$user->isOwner())

                                                        <form class="toggle-user-form" action="{{ route('profile.block.user',$user->id) }}" method="POST">
                                                            @csrf
                                                            @method('PATCH')

                                                            <input type="hidden" name="is_active" value="{{ $user->is_active ? 0:1 }}">

                                                            <button type="submit" class="btn btn-sm btn-{{ $user->is_active ? 'danger':'success' }}-rgba">
                                                                {{ $user->is_active ? 'غیرفعال':'فعال' }}
                                                            </button>

                                                        </form>

                                                    @endif
                                                </td>

                                                <td>
                                                    @if(!$user->isOwner())

                                                        <form class="delete-user-form" action="{{ route('profile.delete.user',$user->id) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button class="btn btn-sm btn-danger-rgba">
                                                                حذف
                                                            </button>

                                                        </form>

                                                    @endif
                                                </td>

                                            </tr>

                                        @empty

                                            <tr>
                                                <td colspan="6" class="text-center text-muted">
                                                    هیچ کاربری یافت نشد
                                                </td>
                                            </tr>

                                        @endforelse

                                        </tbody>

                                    </table>

                                </div>
                            </div>
                        </div>
                    @endif



                    <div class="card">

                        <div class="card-header">
                            <h5 class="card-title mb-0">ویرایش پروفایل</h5>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-lg-6">
                                    @include('profile.partials.update-profile-information-form',['user'=>auth()->user()])
                                </div>

                                <div class="col-lg-6">
                                    @include('profile.partials.update-password-form')
                                </div>

                                @if(!auth()->user()->isOwner())
                                    <div class="col-lg-12 mt-4">
                                        @include('profile.partials.delete-user-form')
                                    </div>
                                @endif

                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>


    <script>

        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content')

        function notify(message){
            alert(message)
        }



        /*
        |--------------------------------------------------------------------------
        | Register Admin
        |--------------------------------------------------------------------------
        */

        const registerForm = document.querySelector('#register-admin-form')

        if(registerForm){

            registerForm.addEventListener('submit',async e=>{

                e.preventDefault()

                const formData = new FormData(registerForm)

                const res = await fetch(registerForm.action,{
                    method:'POST',
                    headers:{
                        'X-CSRF-TOKEN':csrf,
                        'Accept':'application/json'
                    },
                    body:formData
                })

                const data = await res.json()

                if(data.success){

                    notify(data.message)

                    registerForm.reset()

                    setTimeout(()=>{
                        location.reload()
                    },500)

                }else{
                    notify(data.message)
                }

            })

        }



        /*
        |--------------------------------------------------------------------------
        | Toggle User Status
        |--------------------------------------------------------------------------
        */

        document.querySelectorAll('.toggle-user-form').forEach(form=>{

            form.addEventListener('submit',async e=>{

                e.preventDefault()

                const formData = new FormData(form)

                const res = await fetch(form.action,{
                    method:'POST',
                    headers:{
                        'X-CSRF-TOKEN':csrf,
                        'X-HTTP-Method-Override':'PATCH',
                        'Accept':'application/json'
                    },
                    body:formData
                })

                const data = await res.json()

                if(data.success){
                    notify(data.message)
                    location.reload()
                }else{
                    notify(data.message)
                }

            })

        })



        /*
        |--------------------------------------------------------------------------
        | Delete User
        |--------------------------------------------------------------------------
        */

        document.querySelectorAll('.delete-user-form').forEach(form=>{

            form.addEventListener('submit',async e=>{

                e.preventDefault()

                if(!confirm('آیا مطمئن هستید؟')) return

                const formData = new FormData(form)

                const res = await fetch(form.action,{
                    method:'POST',
                    headers:{
                        'X-CSRF-TOKEN':csrf,
                        'X-HTTP-Method-Override':'DELETE',
                        'Accept':'application/json'
                    },
                    body:formData
                })

                const data = await res.json()

                if(data.success){

                    notify(data.message)

                    const row = form.closest('tr')

                    if(row) row.remove()

                }else{
                    notify(data.message)
                }

            })

        })



        /*
        |--------------------------------------------------------------------------
        | Update Profile
        |--------------------------------------------------------------------------
        */

        const profileForm = document.querySelector('#update-profile-form')

        if(profileForm){

            profileForm.addEventListener('submit',async e=>{

                e.preventDefault()

                const formData = new FormData(profileForm)

                const res = await fetch(profileForm.action,{
                    method:'POST',
                    headers:{
                        'X-CSRF-TOKEN':csrf,
                        'X-HTTP-Method-Override':'PATCH',
                        'Accept':'application/json'
                    },
                    body:formData
                })

                const data = await res.json()

                notify(data.message)

            })

        }



        /*
        |--------------------------------------------------------------------------
        | Update Password
        |--------------------------------------------------------------------------
        */

        const passwordForm = document.querySelector('#update-password-form')

        if(passwordForm){

            passwordForm.addEventListener('submit',async e=>{

                e.preventDefault()

                const formData = new FormData(passwordForm)

                const res = await fetch(passwordForm.action,{
                    method:'POST',
                    headers:{
                        'X-CSRF-TOKEN':csrf,
                        'X-HTTP-Method-Override':'PUT',
                        'Accept':'application/json'
                    },
                    body:formData
                })

                const data = await res.json()

                if(data.success){
                    notify(data.message)
                    passwordForm.reset()
                }else{
                    notify(data.message)
                }

            })

        }



        /*
        |--------------------------------------------------------------------------
        | Delete Account
        |--------------------------------------------------------------------------
        */

        const deleteAccountForm = document.querySelector('#delete-account-form')

        if(deleteAccountForm){

            deleteAccountForm.addEventListener('submit',async e=>{

                e.preventDefault()

                if(!confirm('آیا مطمئن هستید که میخواهید اکانت خود را حذف کنید؟')) return

                const formData = new FormData(deleteAccountForm)

                const res = await fetch(deleteAccountForm.action,{
                    method:'POST',
                    headers:{
                        'X-CSRF-TOKEN':csrf,
                        'X-HTTP-Method-Override':'DELETE',
                        'Accept':'application/json'
                    },
                    body:formData
                })

                const data = await res.json()

                if(data.success){
                    notify(data.message)
                    window.location='/'
                }else{
                    notify(data.message)
                }

            })

        }

    </script>

@endsection