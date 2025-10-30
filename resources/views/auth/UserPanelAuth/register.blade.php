@extends('auth.UserPanelAuth.user-panel-auth')
@section('userpanel-auth-content')
@push('title')
<title>User-Registration | {{env('APP_NAME')}}</title>
@endpush
<div id="registrationdiv">
    <div class="row h-100 align-items-center justify-content-start min-height-100vh ms-5">
        <div class="col-12 col-sm-8 col-md-6 col-lg-5 col-xl-4">
            <form action="{{ route('user.RegisterUser') }}" method="POST">
                @csrf
                <div class="bg-secondary rounded p-4 p-sm-5 my-4 mx-3 card-default authentication-form">
                    <div class="d-flex align-items-center justify-content-center mb-3">
                        <h3 class="text-uppecase fw-bold">USER REGISTRATION</h3>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingText" placeholder="Username" name="username">
                        <label for="floatingText">Name</label>
                        @error('username')
                        <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-floating mb-3">
                        <input type="email" class="form-control" id="floatingText" placeholder="Email Address" name="email">
                        <label for="floatingText">Email address</label>
                        @error('email')
                        <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingText" placeholder="City" name="city">
                        <label for="floatingText">City</label>
                        @error('city')
                        <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" placeholder="State" name="state">
                        <label for="floatingText">State</label>
                        @error('state')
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
                    <button type="submit" class="btn btn-primary py-3 w-100 mb-4">Sign Up</button>
                    <p class="text-center mb-0">Already have an Account? <a href="{{route('user.login')}}">Sign In</a></p>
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
