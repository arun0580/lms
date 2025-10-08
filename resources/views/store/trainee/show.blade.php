@extends('layouts.store')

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
<link rel="stylesheet" href="{{ url('/') }}/assets/assets/examples/css/advanced/alertify.min599c.css?v4.0.2">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
@endsection

@section('content')
<!-- Page -->
<div class="page">
    <div class="page-header">
      <h1 class="page-title">Course Details Of {{$trainee->first_name.' '.$trainee->last_name}}</h1>
      {!! $breadcrumb !!}
      <div class="page-header-actions">
        <a class="btn btn-sm btn-inverse btn-round" href="{{route('store.trainee.create')}}">
          <i class="icon wb-upload" aria-hidden="true"></i>
          <span class="hidden-sm-down">Create Trainee</span>
        </a>
      </div>
    </div>

    <div class="page-content">
      <!-- Panel Basic -->
      <div class="panel">
        <header class="panel-heading">
          <div class="panel-actions"></div>
          <h3 class="panel-title">Course Details Of {{$trainee->first_name.' '.$trainee->last_name}}</h3>
        </header>
        <div class="panel-body">
          <table class="table table-hover dataTable table-striped w-full" id="storeDataTable">
            <thead>
              <tr>
                <th>#</th>
                <th>Course</th>
                <th>No of Attempts</th>
                <th>Status</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
            @php $rowNumber = 1; @endphp
              @forelse($latestTests as $key => $attempts)
              <tr>
              <td>{{ $rowNumber }}</td>
                <td>{{$attempts['course']}}</td>
                <td>{{$attempts['attemptsCount'] }}</td>
                @if(!empty($attempts['latestTest']->test_status == 'pass'))
                <td style="color:#008000;"> Completed on {{\Carbon\Carbon::parse($attempts['latestTest']->created_at)->format('M-d-Y')}}</td>
                @elseif(!empty($attempts['latestTest']->test_status == 'fail'))
                <td style="color:#ff0000;"> Failed </td>
                @elseif(!empty($attempts['latestTest']->test_status == 'start') || !empty($attempts['latestTest']->test_status == 'finished'))
                <td style="color:#3e8ef7;"> Pending </td>
                @else
                <td> - </td>
                @endif
                @if(!empty($attempts['latestTest']->test_status == 'pass'))
                @php
        $certificateName = 'HFC_Certificate_' . $attempts['latestTest']->user_id . '_' . $attempts['latestTest']->id . '.pdf';
        $certificatePath = 'certificates/' . $certificateName;
        $certificateUrl = asset('storage/' . $certificatePath);
     @endphp


                <td><a href="{{ $certificateUrl }}" download="{{ $certificateName }}"> <i class="wb-download mr-5" aria-hidden="true"></i>Download Certificate</a></td>
               
                @elseif(!empty($attempts['latestTest']->test_status == 'fail'))
                <td> <button class="red-600 reattempt pl-0" form="testStartButton_{{$attempts['courseId']}}" name="testStartButton_{{$attempts['courseId']}}" ><i class="fa-solid fa-play mr-5"></i>Reattempt</button><br/>
              <form id="testStartButton_{{$attempts['courseId']}}" action="{{ route('store.test.store')}}" method="POST">
                  {{ csrf_field() }}
                  <input type="hidden" name="course_id" value="{{$attempts['courseId']}}">
                  <input type="hidden" name="user_id" value="{{$attempts['latestTest']->user_id}}">
              </form></td>
                @elseif(!empty($attempts['latestTest']->test_status == 'start'))
                <td><a class="blue-600" href="{{route('store.test.show',$attempts['latestTest']->id)}}" title="Re-Test"><i class="fa-solid fa-play mr-5"></i>Start Test</a></td>
                @else
                <td> - </td>
                @endif
              </tr>
              @php $rowNumber++; @endphp
              @empty
              <tr>
                <td colspan="4">No data found</td>
              </tr>
              
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
      <!-- End Panel Basic -->
    </div>
  </div>
  <!-- End Page -->

@endsection


@section('pageScripts')
<!-- Plugins For This Page -->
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
<script src="{{ url('/') }}/assets/global/vendor/asrange/jquery-asRange.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/bootbox/bootbox.min599c.js?v4.0.2"></script>

<!-- Page -->
<script src="{{ url('/') }}/assets/assets/js/Site.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/asscrollable.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/slidepanel.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/switchery.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/datatables.min599c.js?v4.0.2"></script>

<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>


<script src="{{ url('/') }}/assets/assets/examples/js/tables/datatable.min599c.js?v4.0.2"></script>

<script>
  $(document).ready(function(){
    $('#storeDataTable').DataTable( {
        "iDisplayLength":10,
        "recordsTotal":3615,
        "pagingType": "full_numbers"
    } );
  });
</script>
<script>
    function removeTrainee(userId) {
      swal({
        title: "Are you sure?",
        text: "You want to remove this trainee",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
       
    $.ajax({
            url: "{{ route('store.trainee.deleteTrainee') }}",
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                userId: userId,
                
            },
            success: function(response) {
               
               swal("The trainee has been deleted!", {
            icon: "success",
        }).then(() => {
            location.reload();
        });
            },
            error: function(xhr) {
             // alert('Error: ' + xhr.responseJSON.message);
              
                swal('Error: Something went wrong.', {
               icon: "error",
                }).then(() => {
            location.reload();
                 });
            }
        });

      }

      });
    }
  </script>
@endsection
