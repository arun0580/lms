@extends('layouts.admin')

@section('pageStyle')

<!-- Page -->
<link rel="stylesheet" href="{{ url('/') }}/assets/assets/examples/css/forms/layouts.min599c.css?v4.0.2">

@section('content')
<!-- Page -->
<div class="page">
    <div class="page-header">
      <h1 class="page-title">Edit Trainer</h1>
      {!! $breadcrumb !!}
    </div>

    <div class="page-content">
      <div class="panel">
        <div class="panel-body container-fluid">
          <div class="row row-lg">
            <div class="col-md-12">
                <form method="POST" action="{{route('admin.trainer.update',$trainer->id)}}">
                    @csrf
                    @method('PUT')
                    <!-- Example Basic Form (Form grid) -->
                    <div class="example-wrap">
                        <h4 class="example-title">Edit Trainer</h4>
                        <div class="example">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="ownerFirstName">First Name</label>
                                    <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="ownerFirstName" name="first_name" placeholder="First Name" autocomplete="off" value="{{ old('first_name', $trainer->first_name) }}" />
                                    @error('first_name')<div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="ownerLastName">Last Name</label>
                                    <input type="text" class="form-control" id="ownerLastName" name="last_name" placeholder="Last Name" autocomplete="off" value="{{ old('last_name', $trainer->last_name) }}"/>
                                </div>
                            </div>
                            <!--<div class="form-group">
                                <label class="form-control-label">Gender</label>
                                <div>
                                <div class="radio-custom radio-default radio-inline">
                                    <input type="radio" id="ownerGenderMale" name="gender" value="Male" @if(old('gender')=='Male') checked @endif/>
                                    <label for="ownerGenderMale">Male</label>
                                    </div>
                                    <div class="radio-custom radio-default radio-inline">
                                    <input type="radio" id="ownerGenderFemale" name="gender" value="Female" @if(old('gender')=='Female') checked @endif/>
                                    <label for="ownerGenderFemale">Female</label>
                                    </div>
                                    <div class="radio-custom radio-default radio-inline">
                                    <input type="radio" id="ownerGenderOther" name="gender" value="Other" @if(old('gender')=='Other') checked @endif/>
                                    <label for="ownerGenderOther">Other</label>
                                    </div>
                                </div>
                                @error('gender')<div class="invalid-feedback" style="display: inline;">{{ $message }}</div>@enderror
                            </div>-->
                            <div class="row">
                            <div class="form-group col-md-6">
                                <label class="form-control-label" for="ownerEmail">Email Address</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="ownerEmail" name="email" placeholder="Email Address" autocomplete="off" value="{{ old('email', $trainer->email) }}"/>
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
                            <!--<div class="form-group">
                                <label class="form-control-label" for="ownerConfirmPassword">Confirm Password</label>
                                <input type="password" class="form-control" id="ownerConfirmPassword" name="password_confirmation" placeholder="Conform Password" autocomplete="off" />
                            </div>-->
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
