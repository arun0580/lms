@extends('layouts.trainee')

@section('pageStyle')
<!-- Plugins For This Page -->
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/chartist/chartist.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/jvectormap/jquery-jvectormap.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/chartist-plugin-tooltip/chartist-plugin-tooltip.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/alertify/alertify.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/notie/notie.min599c.css?v4.0.2">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">


<!-- Page -->
<link rel="stylesheet" href="{{ url('/') }}/assets/assets/examples/css/dashboard/v1.min599c.css?v4.0.2">
<style>
.result-info
{
	position: absolute;
    z-index: 2;
    top: 15px;
    right: 30px;
	padding: 1px 8px 0px;
    min-width: 70px;
}

.download-info
{
	position: absolute;
    z-index: 2;
    bottom: 95px;
    right: 30px;
	padding: 1px 15px;
}
.mr-5
{
	margin-right:5px;
}
</style>

@endsection

@section('content')
<!-- Page -->
  <div class="page">
    <div class="page-content container-fluid">
	
	<h4 class="mb-20">Course Details</h4>
      <div class="row">
        @forelse($courses as $course)
        <div class="col-lg-4 col-sm-12">
      
        @if(isset($latestTests[$course->id]))
        @php
        $certificateName = 'HFC_Certificate_' . $latestTests[$course->id]->user_id . '_' . $latestTests[$course->id]->id . '.pdf';
        $certificatePath = 'certificates/' . $certificateName;
        $certificateUrl = asset('storage/' . $certificatePath);
    @endphp
        @if($latestTests[$course->id]->test_status == 'pass')
		<span type="button" class="btn btn-success result-info waves-effect waves-classic"><i class="fa-solid fa-graduation-cap mr-10"></i>Pass</span>
		<a href="{{ $certificateUrl }}" download="{{ $certificateName }}" download="{{ $certificateName }}" class="btn btn-warning download-info waves-effect waves-classic"> <i class="wb-download mr-10" aria-hidden="true"></i>Download Certificate</a>
   @elseif($latestTests[$course->id]->test_status == 'fail')
		<span type="button" class="btn btn-danger result-info waves-effect waves-classic"><i class="fa-solid fa-circle-exclamation mr-10"></i>Fail</span>
   @endif
   @endif
    <!-- Widget -->
		  <a href="{{route('trainee.course.show',$course->id)}}">
          <div class="card card-inverse overlay">
          @if($course->thumbnail)
          <img class="card-img overlay-figure h-only-xs-250 h-only-sm-250"  style="height: 300px;" src="{{$course->thumbnail->path}}"alt="...">
                          
                            @endif
           
            <div class="thumbnail-card-img-overlay">
              <div class="vertical-align-middle">
                            <h5 class="card-title">{{$course->name}}</h3>
             
              </div>
            </div>
          </div>
		  </a>
          <!-- End Widget -->
        </div>
        @empty
        @endforelse
      </div>
    </div>
  </div>
  <!-- End Page -->
@endsection


@section('pageScripts')
<!-- Plugins For This Page -->
<script src="{{ url('/') }}/assets/global/vendor/plyr/plyr599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/matchheight/jquery.matchHeight-min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/imagesloaded/imagesloaded.pkgd.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/masonry/masonry.pkgd.min599c.js?v4.0.2"></script>

<!-- Page -->
<script src="{{ url('/') }}/assets/assets/js/Site.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/asscrollable.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/slidepanel.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/switchery.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/plyr.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/matchheight.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/masonry.min599c.js?v4.0.2"></script>

<script>
    (function(document, window, $) {
      'use strict';

      var Site = window.Site;
      $(document).ready(function() {
        Site.run();
      });
    })(document, window, jQuery);
  </script>

@endsection
