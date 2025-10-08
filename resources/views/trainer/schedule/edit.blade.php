@extends('layouts.trainer')

@section('pageStyle')

<!-- Page -->
<link rel="stylesheet" href="{{ url('/') }}/assets/assets/examples/css/forms/layouts.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/blueimp-file-upload/jquery.fileupload.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/dropify/dropify.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/timepicker/jquery-timepicker.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/bootstrap-datepicker/bootstrap-datepicker.min599c.css?v4.0.2">

@section('content')
<!-- Page -->
<div class="page">
    <div class="page-header">
      <h1 class="page-title">Edit Schedule Training</h1>
      {!! $breadcrumb !!}
    </div>

    <div class="page-content">
      <div class="panel">
        <div class="panel-body container-fluid">
          <div class="row row-lg">
            <div class="col-md-12">
                <form method="POST" action="{{route('trainer.schedule.update',$trainingshedule->id)}}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <!-- Example Basic Form (Form grid) -->
                    <div class="example-wrap">
                        <h4 class="example-title">Edit Schedule Training</h4>
                        <div class="example">
                        
  <div class="row">
    <div class="form-group col-md-4">
    <label class="form-control-label" for="requestDate">Date</label>
      <div class="input-daterange-wrap">
        <div class="input-group">
            <span class="input-group-addon">
              <i class="icon wb-calendar" aria-hidden="true"></i>
            </span>
            @php
           $requestDate = \Carbon\Carbon::parse($trainingshedule->date_from)->format('d-m-Y');
           $starttime = \Carbon\Carbon::parse($trainingshedule->date_from)->format('h:i A');
           $endtime = \Carbon\Carbon::parse($trainingshedule->date_from)->format('h:i A');
            @endphp
            <input type="text" class="form-control datepair-date datepair-start" id="requestDate" name="requestDate" value="{{ old('requestDate', $requestDate) }}">
            @error('requestDate')<div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
        </div>
    </div>
    <div class="form-group col-md-4">
    <label class="form-control-label" for="requestTime">Start Time</label>
      <div class="input-group">
        <span class="input-group-addon">
          <i class="icon wb-time" aria-hidden="true"></i>
        </span>
        <input type="text" class="form-control datepair-time datepair-start ui-timepicker-input" data-plugin="timepicker" id="requestTime" name="requestTime" value="{{ old('requestTime', $starttime) }}">
        @error('requestTime')<div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>
    </div>

    <div class="form-group col-md-4">
    <label class="form-control-label" for="requestEndTime">End Time</label>
      <div class="input-group">
        <span class="input-group-addon">
          <i class="icon wb-time" aria-hidden="true"></i>
        </span>
        <input type="text" class="form-control datepair-time datepair-start ui-timepicker-input" data-plugin="timepicker" id="requestEndTime" name="requestEndTime" value="{{ old('requestTime', $endtime) }}" autocomplete="off">
        @error('requestEndTime')<div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>
    </div>
  </div>

  <div class="row">
  <div class="form-group col-md-6">
                                <label class="form-control-label" for="course">Course</label>
                                <select class="form-control @error('course') is-invalid @enderror" id="course" name="course">
                                    <option value="">Select Course</option>
                                    @foreach($courses as $course)
                                    <option value="{{$course->id}}" @if(old('course',$trainingshedule->course_id) == $course->id) selected @endif>{{$course->name}}</option>
                                    @endforeach
                                   
                                </select>
                                @error('course')<div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label class="form-control-label" for="store">Store</label>
                                <select class="form-control @error('store') is-invalid @enderror" id="store" name="store">
                                    <option value="">Select Store</option>
                                    @foreach($stores as $store)
                                    <option value="{{$store->id}}" @if(old('store',$trainingshedule->store_id)==$store->id) selected @endif>{{$store->store_name}}</option>
                                    @endforeach
                                   
                                </select>
                                @error('store')<div class="invalid-feedback">{{ $message }}</div> @enderror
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
<script src="{{ url('/') }}/assets/global/vendor/jquery-ui/jquery-ui.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/blueimp-tmpl/tmpl.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/blueimp-canvas-to-blob/canvas-to-blob.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/blueimp-load-image/load-image.all.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/blueimp-file-upload/jquery.fileupload599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/blueimp-file-upload/jquery.fileupload-process599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/blueimp-file-upload/jquery.fileupload-image599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/blueimp-file-upload/jquery.fileupload-audio599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/blueimp-file-upload/jquery.fileupload-video599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/blueimp-file-upload/jquery.fileupload-validate599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/blueimp-file-upload/jquery.fileupload-ui599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/dropify/dropify.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/timepicker/jquery.timepicker.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/bootstrap-datepicker/bootstrap-datepicker.min599c.js?v4.0.2"></script>

<!-- Page -->
<script src="{{ url('/') }}/assets/assets/js/Site.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/asscrollable.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/slidepanel.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/switchery.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/jquery-placeholder.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/asscrollable.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/slidepanel.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/switchery.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/dropify.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/jt-timepicker.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/bootstrap-datepicker.min599c.js?v4.0.2"></script>



<script>
(function(document, window, $) {
    'use strict';

    var Site = window.Site;
    $(document).ready(function() {
        Site.run();
        $("#requestDate").datepicker({
          format: 'dd-mm-yyyy',
          startDate: new Date(`{{date('Y-m-d')}}`),
        });
        $("#requestTime").timepicker();
        $("#requestEndTime").timepicker();
    });
})(document, window, jQuery);
</script>

@endsection
