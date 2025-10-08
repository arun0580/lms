@extends('layouts.store')

@section('pageStyle')

<!-- Page -->
<link rel="stylesheet" href="{{ url('/') }}/assets/assets/examples/css/forms/layouts.min599c.css?v4.0.2">

@section('content')
<!-- Page -->

<style>
    .form-check-input {
        margin-left: 0px !important;
    }
    #infocnt{
        color: #007bff;
    font-size: 13px;
    font-weight: 500;
	position:relative;
	top: -7px;
    margin-bottom: 20px;
    }
	.minus-position
	{
		top:-50px !important;	
		margin-bottom: 0px !important;		
	}
    </style>
<div class="page">
    <div class="page-header">
      <h1 class="page-title">Create Trainee</h1>
      {!! $breadcrumb !!}
    </div>

    <div class="page-content">
      <div class="panel">
        <div class="panel-body container-fluid">
          <div class="row row-lg">
            <div class="col-md-12">
                <form method="POST" action="{{route('store.trainee.storetrainee')}}">
                    @csrf
                    <!-- Example Basic Form (Form grid) -->
                    <div class="example-wrap">
                        <h4 class="example-title">Create Trainee</h4>
                        <div class="example">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="ownerFirstName">First Name</label>
                                    <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="ownerFirstName" name="first_name" placeholder="First Name" autocomplete="off" value="{{old('first_name')}}"/>
                                    @error('first_name')<div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="ownerLastName">Last Name</label>
                                    <input type="text" class="form-control" id="ownerLastName" name="last_name" placeholder="Last Name" autocomplete="off" value="{{old('last_name')}}"/>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-3 pt-10">
                                <input class="form-check-input" type="radio" name="testtype" value="online" id="testtype_online" checked>
                               <label class="form-check-label" for="testtype_online">
                               Conduct Online Test
                               </label>
                                </div>
                                <div class="form-group col-md-3 pt-10">
                                <input class="form-check-input" type="radio" name="testtype" value="realtime" id="testtype_realtime">
                               <label class="form-check-label" for="testtype_realtime">
                                Conduct Realtime Test
                              </label> 
							  
                            </div>
                            <div class="form-group col-md-6"  id="course-section">
                            <label class="form-control-label" for="course">Course</label>
                                <select class="form-control @error('course') is-invalid @enderror" id="course" name="course">
                                    <option value="">Select Course</option>
                                    @foreach($courses as $course)
                                    <option value="{{$course->id}}" @if(old('course')==$course->id) selected @endif>{{$course->name}}</option>
                                    @endforeach
                                   
                                </select>
                                @error('course')<div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
								<span class="col-md-12" id="infocnt">The trainee can log in using the credentials provided below to access their self-account and conduct the online test.</span>
                                
                            </div>
                           
                            <div class="row">
                            <div class="form-group col-md-6">
                                <label class="form-control-label" for="ownerEmail">Email Address</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="ownerEmail" name="email" placeholder="Email Address" autocomplete="off" value="{{old('email')}}"/>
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
                            <div class="row">
                            <input type="hidden"  id="store" name="store" value="{{Auth::user()->store_id}}"/>
                            <!--<div class="form-group col-md-6">
                                <label class="form-control-label" for="store">Store</label>
                                <select class="form-control @error('store') is-invalid @enderror" id="store" name="store">
                                    <option value="">Select Store</option>
                                    @foreach($stores as $store)
                                    <option value="{{$store->id}}" @if(old('store')==$store->id) selected @endif>{{$store->store_name}}</option>
                                    @endforeach
                                </select>
                                @error('store')<div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>-->
                         </div>
                           
                            <div class="form-group float-right">
                                <button type="submit" id="createtrainee" class="btn btn-primary">Create and Start Test</button>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    var onlineTestRadio = document.getElementById('testtype_online');
    var offlineTestRadio = document.getElementById('testtype_realtime');
    var courseSection = document.getElementById('course-section');
    var submitButton = document.getElementById('createtrainee');
    var ownerEmail = document.querySelector('label[for="ownerEmail"]');
    var ownerPassword = document.querySelector('label[for="ownerPassword"]');
    var infocnt = document.getElementById('infocnt');

    function toggleCourseSection() {
        if (onlineTestRadio.checked) {
            courseSection.style.display = 'none';
            submitButton.textContent = 'Create';
            ownerEmail.textContent = 'Email Address';
            ownerPassword.textContent = 'Password';
            infocnt.textContent = 'The trainee can log in using the credentials provided below to access their self-account and conduct the online test.';
			infocnt.classList.remove('minus-position');
        } else {
            courseSection.style.display = 'block';
            submitButton.textContent = 'Create and Start Test';
            ownerEmail.textContent = 'Email Address (Optional)';
            ownerPassword.textContent = 'Password (Optional)';
            infocnt.textContent = "The test will be conducted immediately using the store owner's account.";
			infocnt.classList.add('minus-position');
        }
    }

    // Initial call to set the correct state on page load
    toggleCourseSection();

    // Add event listeners to the radio buttons
    onlineTestRadio.addEventListener('change', toggleCourseSection);
    offlineTestRadio.addEventListener('change', toggleCourseSection);
});
</script>


@endsection
