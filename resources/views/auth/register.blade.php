@extends('layouts.login')

@section('content')
<!-- Page -->
<div class="page vertical-align text-center" data-animsition-in="fade-in" data-animsition-out="fade-out">
    <div class="page-content vertical-align-middle animation-slide-top animation-duration-1">
        <div class="brand">
            <img class="brand-img" style="width: 75px;" src="{{ url('/') }}/assets/assets/images/logo.png" alt="...">
            <h2 class="brand-text">Home Style Fried Chicken | LMS</h2>
        </div>
        <form method="post" action="{{ route('register') }}">
            @csrf
            <div class="form-group">
                <label class="sr-only" for="inputEmail">First Name</label>
                <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" placeholder="First Name" value="{{ old('first_name') }}">
                @error('first_name')<div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="sr-only" for="last_name">Last Name</label>
                <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Last Name" value="{{ old('last_name') }}">
            </div>
            <div class="form-group">
                <label class="sr-only" for="gender">Gender</label>
                <select name="store" id="gender" class="form-control @error('gender') is-invalid @enderror">
                    <option value="">please select gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
                @error('gender')<div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="sr-only" for="store">Store</label>
                <select name="store" id="store" class="form-control @error('store') is-invalid @enderror">
                    <option value="">please select store</option>
                    @forelse($stores as $store)
                    <option value="{{ $store->id }}">{{ $store->store_name }}</option>
                    @empty
                    <option value="">No Store Found</option>
                    @endforelse
                </select>
                @error('store')<div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="sr-only" for="inputEmail">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="inputEmail" name="email" placeholder="Email" value="{{ old('email') }}">
                @error('email')<div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="sr-only" for="inputPassword">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Password">
                @error('password')<div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="sr-only" for="inputPassword">Confirm Password</label>
                <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password-confirm" name="password_confirmation" placeholder="Password">
                @error('password_confirmation')<div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary btn-block">Sign in</button>
        </form>
        <p>Have account already? Please go to <a href="{{ route('login') }}">Sign In</a></p>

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
