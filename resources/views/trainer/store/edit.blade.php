@extends('layouts.trainer')

@section('pageStyle')

<!-- Page -->
<link rel="stylesheet" href="{{ url('/') }}/assets/assets/examples/css/forms/layouts.min599c.css?v4.0.2">

@section('content')
<!-- Page -->
<div class="page">
    <div class="page-header">
      <h1 class="page-title">Edit Store</h1>
      {!! $breadcrumb !!}
    </div>

    <div class="page-content">
      <div class="panel">
        <div class="panel-body container-fluid">
          <div class="row row-lg">
            <div class="col-md-12">
                <form method="POST" action="{{route('trainer.store.update',$store->id)}}">
                    @csrf
                    @method('PUT')
                    <!-- Example Basic Form (Form grid) -->
                    <div class="example-wrap">
                        <h4 class="example-title">Edit Store</h4>
                        <div class="example">

                        <input type="hidden" class="form-control" id="storeOwner_id" name="store_Owner_id"  value="{{ $owner->id }}"/>
                        
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="storeName">Account name</label>
                                    <input type="text" class="form-control @error('store_name') is-invalid @enderror" id="storeName" name="store_name" placeholder="Store Name" autocomplete="off" value="{{ old('store_name', $store->store_name) }}"/>
                                    @error('store_name')<div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="form-group col-md-6">
                                <label class="form-control-label" for="storeAddress">Address</label>
                                <textarea id="storeAddress" name="address" class="form-control @error('address') is-invalid @enderror" placeholder="Address"> {{old('address', $store->address)}}</textarea>
                                @error('address')<div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            </div>                       
                        </div>
                    </div>
                    <div class="example-wrap">
                        <h4 class="example-title">Owner Details</h4>
                        <div class="example">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="ownerFirstName">First Name</label>
                                    <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="ownerFirstName" name="first_name" placeholder="First Name" autocomplete="off" value="{{old('first_name', $owner->first_name)}}"/>
                                    @error('first_name')<div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="ownerLastName">Last Name</label>
                                    <input type="text" class="form-control" id="ownerLastName" name="last_name" placeholder="Last Name" autocomplete="off" value="{{old('last_name', $owner->last_name)}}"/>
                                </div>
                            </div>
                            <div class="row">
                            <div class="form-group col-md-6">
                                <label class="form-control-label" for="ownerEmail">Email Address</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="ownerEmail" name="email" placeholder="Email Address" autocomplete="off" value="{{old('email', $owner->email)}}"/>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label class="form-control-label" for="ownerPassword">Password</label>
                                <div class="input-group">
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="ownerPassword" name="password" placeholder="Password" autocomplete="off" />
                                <div class="input-group-append">
                               <span class="input-group-text" id="togglePassword">
                               <i class="wb-eye"></i>
                              </span>
                              </div>
                              </div>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            </div>
                            
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </div>
                    </div>
                </form>
                <!-- End Example Basic Form (Form grid) -->
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- End Page -->
@endsection


@section('pageScripts')
<!-- Plugins For This Page -->
<script src="{{ url('/') }}/assets/global/vendor/jquery-placeholder/jquery.placeholder599c.js?v4.0.2"></script>

<!-- Page -->
<script src="{{ url('/') }}/assets/assets/js/Site.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/asscrollable.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/slidepanel.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/switchery.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/jquery-placeholder.min599c.js?v4.0.2"></script>

<script>
(function(document, window, $) {
    'use strict';

    var Site = window.Site;
    $(document).ready(function() {
    Site.run();
    });
})(document, window, jQuery);
</script>

<script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.querySelector('#togglePassword');
            const password = document.querySelector('#ownerPassword');

            togglePassword.addEventListener('click', function () {
                // Toggle the type attribute
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);

                // Toggle the eye / eye slash icon
                this.querySelector('i').classList.toggle('wb-eye');
                this.querySelector('i').classList.toggle('wb-eye-close');
            });
        });
    </script>

@endsection
