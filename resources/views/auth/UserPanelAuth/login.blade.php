@extends('auth.UserPanelAuth.user-panel-auth')
@section('userpanel-auth-content')
@push('title')
<title>User-Login | {{env('APP_NAME')}}</title>
@endpush
<div id="loginbackdiv">
    <div class="row h-100 align-items-center justify-content-start min-height-100vh ms-5">
        <div class="col-12 col-sm-8 col-md-6 col-lg-5 col-xl-4">
            <form action="{{ route('user.LoginUser') }}" method="POST">
                @csrf
                <div class="bg-secondary rounded p-4 p-sm-5 my-4 mx-3 card-default authentication-form">
                    <div class="d-flex align-items-center justify-content-center mb-3">
                        <h2 class="text-uppecase fw-bold">USER LOGIN</h2>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="email" class="form-control" id="floatingInput" placeholder="Email Address" name="email">
                        <label for="floatingInput">Email address</label>
                        @error('email')
                        <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-floating mb-4">
                        <input type="password" class="form-control" id="floatingPassword" placeholder="Password" name="password">
                        <label for="floatingPassword">Password</label>
                        @error('password')
                        <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary py-3 w-100 mb-4">Sign In</button>
                    <p class="text-center mb-0">Don't have an Account? <a href="{{route('user.registration')}}">Sign Up</a></p>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if(Session::has('success'))
        iziToast.success({
            title: 'Success'
            , message: "{{ Session::get('success') }}"
            , position: 'topRight'
        });
        @endif

        @if(Session::has('error'))
        iziToast.error({
            title: 'Error'
            , message: "{{ Session::get('error') }}"
            , position: 'topRight'
        });
        @endif
    });

</script>
@endsection
