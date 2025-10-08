@extends('layouts.login')

@section('content')
<!-- Page -->
<div class="page vertical-align text-center " data-animsition-in="fade-in" data-animsition-out="fade-out">
    <div class="page-content vertical-align-middle animation-slide-top animation-duration-1 login-div">
        <div class="brand">
            <img class="brand-img" style="width: 75px;" src="{{ url('/') }}/assets/assets/images/logo.png" alt="...">
            <h2 class="brand-text">Fried Chicken University</h2>
        </div>
        <form method="post" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label class="sr-only" for="inputEmail">Email</label>
                <input type="email" class="form-control" id="inputEmail" name="email" placeholder="Email">
            </div>
            <div class="form-group">
                <label class="sr-only" for="inputPassword">Password</label>
                <input type="password" class="form-control" id="inputPassword" name="password" placeholder="Password">
            </div>
            <div class="form-group clearfix">
                 <!--<div class="checkbox-custom checkbox-inline checkbox-primary float-left">
                    <input type="checkbox" id="inputCheckbox" name="remember">
                    <label for="inputCheckbox">Remember me</label>
                </div>-->
                <a class="float-right" href="{{ route('password.request') }}">Forgot Password?</a>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Sign in</button>
        </form>
        <!-- <p>Still no account? Please go to <a href="{{ route('register') }}">Register</a></p>-->

        <footer class="page-copyright-inverse ">
            <p>© {{date('Y')}}. Home Style Fried Chicken. All Rights Reserved. </p>
        </footer>
    </div>
</div>
<!-- End Page -->
@endsection
