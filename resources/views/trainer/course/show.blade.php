@extends('layouts.trainer')

@section('pageStyle')
<!-- Plugins For This Page -->

<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/datatables.net-bs4/dataTables.bootstrap4.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/datatables.net-fixedheader-bs4/dataTables.fixedheader.bootstrap4.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/datatables.net-fixedcolumns-bs4/dataTables.fixedcolumns.bootstrap4.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/datatables.net-rowgroup-bs4/dataTables.rowgroup.bootstrap4.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/datatables.net-scroller-bs4/dataTables.scroller.bootstrap4.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/datatables.net-select-bs4/dataTables.select.bootstrap4.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/datatables.net-responsive-bs4/dataTables.responsive.bootstrap4.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/datatables.net-buttons-bs4/dataTables.buttons.bootstrap4.min599c.css?v4.0.2">

<!-- Page -->
<link rel="stylesheet" href="{{ url('/') }}/assets/assets/examples/css/tables/datatable.min599c.css?v4.0.2">

<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/slick-carousel/slick.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/plyr/plyr.min599c.css?v4.0.2">

<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/animsition/animsition.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/asscrollable/asScrollable.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/switchery/switchery.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/intro-js/introjs.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/slidepanel/slidePanel.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/flag-icon-css/flag-icon.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/bootstrap-datepicker/bootstrap-datepicker.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/bootstrap-maxlength/bootstrap-maxlength.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/timepicker/jquery-timepicker.min599c.css?v4.0.2">


<!-- Page -->
<link rel="stylesheet" href="{{ url('/') }}/assets/assets/examples/css/pages/profile-v2.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/assets/examples/css/uikit/modals.min599c.css?v4.0.2">
<style>
  a.list-group-item.not-assign{
    background-color: #ffc6c6;
  }
  a.list-group-item.assign{
    background-color: #bcffc1;
  }

  a.list-group-item.trainee-test{
    background-color: #d2effb;
  }

  a.list-group-item.trainee-test.pass{
    background-color: #bcffc1;
  }

  a.list-group-item.trainee-test.fail{
    background-color: #ffc6c6;
  }
</style>
@endsection

@section('content')
<!-- Page -->
<div class="page">
<div class="page-header">
      {!! $breadcrumb !!}
    </div>
    <div class="page-content container-fluid">
      <div class="row">
        <!-- Left Column -->
        <div class="col-lg-6">

          <!-- User Background -->
          <div class="user-background card card-shadow">
            <div class="card-header card-header-transparent p-20">
              <h4 class="card-title mb-0">{{$course->name}}</h4>
            </div>
            @if(count($course->files) > 0 && $course->files[0]->type == 'video')
            <div class="cover player" data-plugin="plyr" style="padding: 20px;padding-top: 0;">
              <video poster="{{ $course->thumbnail->path }}" controls crossorigin>
                <!-- Video Files -->
                <source type="video/mp4" src="{{$course->files[0]->path}}">
                <!-- Fallback For Browsers That Don'T Support The <Video> Element -->
              </video>
            </div>
            @else
            <div class="card card-inverse overlay">
              <img class="card-img overlay-figure h-only-xs-250 h-only-sm-250" src="{{ $course->thumbnail->path }}"
                alt="...">
              <div class="card-img-overlay overlay-background text-center vertical-align">
                <div class="vertical-align-middle">
                  <h3 class="card-title mb-20">{{$course->name}}</h3>
                  @if(count($course->files) > 0)
                  <a href="{{ $course->thumbnail->path }}" download="{{$course->name}}" class=" btn btn-outline btn-inverse">READ MORE</a>
                  @endif
                </div>
              </div>
            </div>
            @endif
          </div>
          <!-- End User Background -->
        </div>
        <!-- End Left Column -->

        <!-- Right  Column -->
        <div class="col-lg-6">
          <div class="user-info card card-shadow">
                 
            <h4 class="py-10 text-left mx-20">Training Schedule List</h4>
            <div class="px-20 pb-20 pt-0">
             <table class="table table-bordered dataTable" id="sheduleListDataTable">

             <thead>
              <tr>
                <th>Store</th>
                <th>Date & Time</th>
              </tr>
            </thead>
            @forelse($trainingshedule as $key => $shedule)
            <tr>
                <td class="text-left px-20">{{$shedule->store->store_name}}</td>
                <td class="text-left px-20">{{ \Carbon\Carbon::parse($shedule->date_from)->format('M d Y h:i A') }}</td>
              </tr>
              @empty
              <tr>
                <td colspan="5">No data found</td>
              </tr>
              @endforelse
          </table>
           
       </div>
          </div>
       
          <!-- End User Info -->
        </div>
        <!-- End Right  Column -->
		
	
      </div>
    
      <!-- Panel Basic -->
      <div class="panel">
        <header class="panel-heading">
          <div class="panel-actions"></div>
          <h3 class="panel-title">Trainee List</h3>
        </header>
        <div class="panel-body">
          <table class="table table-hover dataTable table-striped w-full" id="traineeListDataTable">
            <thead>
              <tr>
                <th>#</th>
                <th>Store</th>
                <th>Trainee</th>
                <th>No. of Attempts</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
            @if(!empty($trainingDetails))
            @foreach ($trainingDetails as $index => $detail)
              <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{$detail['storeName']}}</td>
                <td> @if(!empty($detail['user'])){{ $detail['user']->first_name.' '.$detail['user']->last_name }}@endif</td>
                <td> {{ $detail['attemptsCount'] }}</td>
                @if(!empty($detail['latestTest']->test_status == 'pass'))
                <td style="color:#008000;"> Completed on {{\Carbon\Carbon::parse($detail['latestTest']->created_at)->format('M-d-Y')}}</td>
                @elseif(!empty($detail['latestTest']->test_status == 'fail'))
                <td style="color:#ff0000;"> Failed </td>
                @else
                <td> - </td>
                @endif
              </tr>
              @endforeach
              @endif
            </tbody>
          </table>
        </div>
      </div>
      <!-- End Panel Basic -->

    </div>
  </div>
  <!-- Modal -->
  <div class="modal fade" id="requestTrainingModal" aria-hidden="true" aria-labelledby="examplePositionCenter" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-simple modal-center">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
          <h4 class="modal-title">Request Training</h4>
        </div>
        <div class="modal-body" style="padding-bottom: 0;">
          <form action="{{route('trainee.trainee-request.store')}}" method="post" id="requestTrainingForm">
            @csrf
            <input type="hidden" name="course_id" value="{{$course->id}}">
            <input type="hidden" name="trainee_id" value="{{Auth::user()->id}}">
            <input type="hidden" name="store_id" value="{{Auth::user()->store_id}}">
            <div class="row">
                <div class="form-group col-md-12">
                  <div class="input-daterange-wrap">
                    <div class="input-daterange">
                      <div class="input-group">
                        <span class="input-group-addon">
                          <i class="icon wb-calendar" aria-hidden="true"></i>
                        </span>
                        <input type="text" class="form-control datepair-date datepair-start" id="requestDate" name="requestDate" value="{{date('d-m-Y',strtotime(date("Y-m-d", mktime()) . " + 1 day"))}}">
                      </div>
                      <div class="input-group">
                        <span class="input-group-addon">
                          <i class="icon wb-time" aria-hidden="true"></i>
                        </span>
                        <input type="text" class="form-control datepair-time datepair-start" data-plugin="timepicker" id="requestTime" name="requestTime" value="{{date('H:i a')}}">
                      </div>
                    </div>
                  </div>
                </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="submit" form="requestTrainingForm" class="btn btn-primary">Request</button>
        </div>
      </div>
    </div>
  </div>
  <!-- End Modal -->
  <div class="modal fade" id="requestShow" aria-hidden="true" aria-labelledby="examplePositionCenter" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-simple modal-center">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
          <h4 class="modal-title">Training Details</h4>
        </div>
        <div class="modal-body" style="padding-bottom: 0;">
          <table class="table table-bordered">

              <tr>
                <th>Trainer</th>
                <td id="request_trainer"></td>
              </tr>
              <tr>
                <th>Trainer Email</th>
                <td id="request_trainer_email"></td>
              </tr>
              <tr>
                <th>Date</th>
                <td id="request_date"></td>
              </tr>
              <tr>
                <th>Store</th>
                <td id="request_store"></td>
              </tr>
          </table>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
@endsection


@section('pageScripts')
<!-- Plugins For This Page -->
<script src="{{ url('/') }}/assets/global/vendor/slick-carousel/slick.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/plyr/plyr599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/bootstrap-datepicker/bootstrap-datepicker.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/timepicker/jquery.timepicker.min599c.js?v4.0.2"></script>


<script src="{{ url('/') }}/assets/global/vendor/datatables.net/jquery.dataTables599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/datatables.net-bs4/dataTables.bootstrap4599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/datatables.net-fixedheader/dataTables.fixedHeader.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/datatables.net-fixedcolumns/dataTables.fixedColumns.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/datatables.net-rowgroup/dataTables.rowGroup.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/datatables.net-scroller/dataTables.scroller.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/datatables.net-responsive/dataTables.responsive.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/datatables.net-responsive-bs4/responsive.bootstrap4.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/datatables.net-buttons/dataTables.buttons.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/datatables.net-buttons/buttons.html5.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/datatables.net-buttons/buttons.flash.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/datatables.net-buttons/buttons.print.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/datatables.net-buttons/buttons.colVis.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/datatables.net-buttons-bs4/buttons.bootstrap4.min599c.js?v4.0.2"></script>


<!-- Page -->
<script src="{{ url('/') }}/assets/assets/js/Site.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/asscrollable.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/slidepanel.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/switchery.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/plyr.min599c.js?v4.0.2"></script>

<script src="{{ url('/') }}/assets/assets/examples/js/pages/profile-v2.min599c.js?v4.0.2"></script>

<script src="{{ url('/') }}/assets/assets/js/Site.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/asscrollable.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/slidepanel.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/switchery.min599c.js?v4.0.2"></script>

<script src="{{ url('/') }}/assets/global/js/Plugin/bootstrap-datepicker.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/jt-timepicker.min599c.js?v4.0.2"></script>

<script>
  $(document).ready(function(){
    $('#traineeListDataTable').DataTable( {
        "iDisplayLength":10,
        "recordsTotal":3615,
        "pagingType": "simple_numbers",
        "language": {
            "paginate": {
                "next": ">",
                "previous": "<"
            }
		}
    } );

    $('#sheduleListDataTable').DataTable( {
        "iDisplayLength":4,
        "recordsTotal":3615,
        "pagingType": "simple_numbers",
		"lengthChange": false,
        "language": {
            "paginate": {
                "next": ">",
                "previous": "<"
            }
		}
    } );
  });
</script>

<script>


  $(document).ready(function(){
    $("#requestTime").timepicker("setTime",new Date)
    $("#requestDate").datepicker({
      format: 'dd-mm-yyyy',
      startDate: new Date(`{{date('Y-m-d',strtotime(date("Y-m-d", mktime()) . " + 1 day"))}}`),
    })
  });
  function openRequestView(reqId){
    let url = "{{route('trainee.trainee-request.show',':id')}}";
    url = url.replace(':id',reqId);
    $.ajax({
        url: url,
        type: 'GET',
        success: function(res) {
          let trainer_name = res.trainer?.first_name || '';
          trainer_name += ' ';
          trainer_name += res.trainer?.last_name || '';
          
          let trainer_email = res.trainer?.email || '';

          $('#request_trainer').html(trainer_name);
          $('#request_trainer_email').html(trainer_email);

          let dateFrom = new Date(res.date_from);
            let day = ('0' + dateFrom.getDate()).slice(-2);
            let month = ('0' + (dateFrom.getMonth() + 1)).slice(-2);
            let year = dateFrom.getFullYear();
            let hours = dateFrom.getHours();
            let minutes = ('0' + dateFrom.getMinutes()).slice(-2);
            let ampm = hours >= 12 ? 'PM' : 'AM';
            hours = hours % 12;
            hours = hours ? hours : 12; // the hour '0' should be '12'
            let formattedTime = ('0' + hours).slice(-2) + ':' + minutes + ' ' + ampm;

            let formattedDate = `${day}-${month}-${year} ${formattedTime}`;

            let dateTo = new Date(res.date_to);

            let endhours = dateTo.getHours();
            let endminutes = ('0' + dateTo.getMinutes()).slice(-2);
            let endampm = endhours >= 12 ? 'PM' : 'AM';
            endhours = endhours % 12;
            endhours = endhours ? endhours : 12; // the hour '0' should be '12'
            let endformattedTime = ('0' + endhours).slice(-2) + ':' + endminutes + ' ' + endampm;

          $('#request_date').html(formattedDate+' - '+endformattedTime);
          $('#request_store').html(res.store?.store_name || '');
          $('#requestShow').modal('show');
        }
    });
  }
</script>

@endsection
