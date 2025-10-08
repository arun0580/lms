@extends('layouts.login')

@section('content')
<!-- Page -->
<div class="page vertical-align text-center " data-animsition-in="fade-in" data-animsition-out="fade-out">
    <div class="page-content vertical-align-middle animation-slide-top animation-duration-1 login-div">
        <div class="brand">
            <img class="brand-img" style="width: 75px;" src="{{ url('/') }}/assets/assets/images/logo.png" alt="...">
            <h2 class="brand-text">Learning Management System</h2>
        </div>
       <div>
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="row mb-3">
                           

                            <div class="col-md-12">
							 <p>Please enter your email address and we'll send you a link to reset your password</p>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0 mt-25">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary btn-block">
                                    {{ __('Submit') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
			<p><a href="{{ route('welcome') }}">Sign In</a></p>

        <footer class="page-copyright-inverse ">
            <p>© {{date('Y')}}. Home Style Fried Chicken. All Rights Reserved. </p>
        </footer>
    </div>
</div>
@endsection
