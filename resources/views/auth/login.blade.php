@extends('layouts.login')

@section('content')
<!-- Page -->
<div class="page vertical-align text-center" data-animsition-in="fade-in" data-animsition-out="fade-out">
    <div class="page-content vertical-align-middle animation-slide-top animation-duration-1">
        <div class="brand">
            <img class="brand-img" style="width: 75px;" src="{{ url('/') }}/assets/assets/images/logo.png" alt="...">
            <h2 class="brand-text">Home Style Fried Chicken | LMS</h2>
        </div>
        <form method="post" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label class="sr-only" for="inputEmail">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="inputEmail" name="email" placeholder="Email" value="{{ old('email') }}">
                @error('email')<div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="sr-only" for="inputPassword">Password</label>
                <input type="password" class="form-control @error('email') is-invalid @enderror" id="inputPassword" name="password" placeholder="Password">
                @error('email')<div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group clearfix">
                <div class="checkbox-custom checkbox-inline checkbox-primary float-left">
                    <input type="checkbox" id="inputCheckbox" name="remember">
                    <label for="inputCheckbox">Remember me</label>
                </div>
                <a class="float-right" href="{{ route('password.request') }}">Forgot password?</a>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Sign in</button>
        </form>
        <p>Still no account? Please go to <a href="{{ route('register') }}">Register</a></p>

        <footer class="page-copyright page-copyright-inverse">
            <p>© {{date('Y')}}. All RIGHT RESERVED.</p>
            <div class="social">
                <a class="btn btn-icon btn-pure" href="javascript:void(0)">
                    <i class="icon bd-twitter" aria-hidden="true"></i>
                </a>
                <a class="btn btn-icon btn-pure" href="javascript:void(0)">
                    <i class="icon bd-facebook" aria-hidden="true"></i>
                </a>
                <a class="btn btn-icon btn-pure" href="javascript:void(0)">
                    <i class="icon bd-dribbble" aria-hidden="true"></i>
                </a>
            </div>
            <p>Powered by NFONICS</p>
        </footer>
    </div>
</div>
<!-- End Page -->
@endsection
