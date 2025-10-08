@extends('layouts.trainer')

@section('pageStyle')
<!-- Plugins For This Page -->
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/chartist/chartist.min599c.css?v4.0.2">

<!-- Page -->
<link rel="stylesheet" href="{{ url('/') }}/assets/assets/examples/css/widgets/chart.min599c.css?v4.0.2">

@endsection

@section('content')
  <!-- Page -->
  <div class="page">
    <div class="page-header">
      <h1 class="page-title">Result Details | {{$traineedetails->first_name.' '.$traineedetails->last_name}} : {{$course->name}}</h1>
     
     

      <ol class="breadcrumb"><li class="breadcrumb-item"><a href="/trainer/">Trainer</a></li>
  <li class="breadcrumb-item"><a href="/trainer/course/{{$course->id}}/">{{$course->name}}</a></li>
  <li class="breadcrumb-item active">Result</li></ol>
  
   @if($testResult == 'pass')
      <div class="text-right pt-20">
      <span type="button" class="btn btn-warning download-info waves-effect waves-classic"> <i class="wb-download mr-5" aria-hidden="true"></i>Download Certificate</span>
      </div>
      @endif
    </div>

    <div class="page-content container-fluid">
      <div class="row" data-plugin="matchHeight" data-by-row="true">

        <div class="col-xl-12 col-md-12">
          <!-- Panel Pie -->
          <div class="card card-shadow" id="chartPie">
            <div class="card-block p-0 p-30 h-full">
              <div class="font-size-20 text-center" style="height:calc(100% - 350px);">
                Result Details
              </div>
              <div class="ct-chart h-250"></div>
              <div class="row no-space mt-40">
                <div class="col-4">
                  <div class="counter">
                    <div class="counter-number-group font-size-14">
                      <span class="counter-number-related">
                        <!--<span class="icon wb-medium-point purple-600"></span>-->
                      </span>
                      <span class="counter-number font-size-24 purple-600">{{$percentageCorrect}}</span>
                    </div>
                    <div class="counter-label text-uppercase purple-600">Correct Answers</div>
                  </div>
                </div>
                <div class="col-4">
                  <div class="counter">
                    <div class="counter-number-group font-size-14">
                      <span class="counter-number-related">
                       <!-- <span class="icon wb-medium-point red-600"></span>-->
                      </span>
                      <span class="counter-number font-size-24 red-600">{{$percentageWrong}}</span>
                    </div>
                    <div class="counter-label text-uppercase red-600">Wrong Answers</div>
                  </div>
                </div>
                <div class="col-4">
                  <div class="counter text-center">
                    <div class="counter-number-group font-size-14">
                      <span class="counter-number-related">
                       <!-- <span class="icon wb-medium-point blue-600"></span>-->
                      </span>
                      <span class="counter-number font-size-24 blue-600">{{$percentageSkipped}}</span>
                    </div>
                    <div class="counter-label text-uppercase blue-600">Skipped Answers</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- End Panel Pie -->
        </div>

      </div>
    </div>
  </div>
  <!-- End Page -->
@endsection


@section('pageScripts')
<!-- Plugins For This Page -->
<script src="{{ url('/') }}/assets/global/vendor/sparkline/jquery.sparkline.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/chartist/chartist.min599c.js?v4.0.2"></script>

<!-- Page -->
<script src="{{ url('/') }}/assets/assets/js/Site.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/assets/examples/js/widgets/chart.min599c.js?v4.0.2"></script>

<script>
    $(document).ready(function(){
        new Chartist.Pie("#chartPie .ct-chart",{series:[{{$percentageCorrect}},{{$percentageWrong}},{{$percentageSkipped}}]},{donut:!0,donutWidth:20,startAngle:0,showLabel:!1})
    });
</script>

<script>
        $(document).ready(function() {
            var certificateUrl = "{{ $certificateUrl }}";
            
            $('.download-info').on('click', function() {
                window.location.href = certificateUrl;
            });
        });
    </script>

@endsection
