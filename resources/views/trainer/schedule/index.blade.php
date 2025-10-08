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

<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/bootstrap-datepicker/bootstrap-datepicker.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/bootstrap-maxlength/bootstrap-maxlength.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/timepicker/jquery-timepicker.min599c.css?v4.0.2">

<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/formvalidation/formValidation.min599c.css?v4.0.2">

<!-- Page -->
<link rel="stylesheet" href="{{ url('/') }}/assets/assets/examples/css/tables/datatable.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/assets/examples/css/advanced/alertify.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/assets/examples/css/forms/validation.min599c.css?v4.0.2">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<link rel="stylesheet" href="{{ url('/') }}/assets/jqueryValidation/css/screen.css">
@endsection

@section('content')
<!-- Page -->
<div class="page">
    <div class="page-header">
      <h1 class="page-title">Training Schedule List</h1>
      {!! $breadcrumb !!}
	    <div class="page-header-actions">
        <a class="btn btn-sm btn-inverse btn-round" href="{{route('trainer.schedule.create')}}">
          <i class="icon wb-calendar" aria-hidden="true"></i>
          <span class="hidden-sm-down">Create Schedule</span>
        </a>
      </div>
    </div>

    <div class="page-content">
      <!-- Panel Basic -->
      <div class="panel">
        <header class="panel-heading">
          <div class="panel-actions"></div>
          <h3 class="panel-title">Training Schedule Details</h3>
        </header>
        <div class="panel-body">
          <table class="table table-hover dataTable table-striped w-full" id="requestDataTable">
            <thead>
              <tr>
                <th>#</th>
                <th>Course</th>
                <th>Store</th>
                <th>Date</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($trainingSchedules as $key => $request)
              <tr>
                <td>{{ $key+1 }}</td>
               <td>{{$request->course->name}}</td>
                <td>{{$request->store->store_name}}</td>
                <td>{{ \Carbon\Carbon::parse($request->date_from)->format('m-d-Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($request->date_from)->format('h:i A') }}</td>
                <td>{{ \Carbon\Carbon::parse($request->date_to)->format('h:i A') }}</td>
                <td><span><a href="{{route('trainer.schedule.edit',$request->id)}}" class="btn"><i class="wb-edit" title="Update"></i></a></span>
                <span><a href="javascript:void(0)" onclick="removeSchedule('{{$request->id}}')" class="btn removicon"><i class="fa fa-trash " title="Remove"></i></a></span></td>
              </tr>
              @empty
              <tr>
                <td colspan="7">No data found</td>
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

<script src="{{ url('/') }}/assets/global/vendor/bootstrap-datepicker/bootstrap-datepicker.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/timepicker/jquery.timepicker.min599c.js?v4.0.2"></script>

<script src="{{ url('/') }}/assets/jqueryValidation/dist/jquery.validate.js"></script>

<!-- Page -->
<script src="{{ url('/') }}/assets/assets/js/Site.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/asscrollable.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/slidepanel.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/switchery.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/datatables.min599c.js?v4.0.2"></script>

<script src="{{ url('/') }}/assets/assets/examples/js/tables/datatable.min599c.js?v4.0.2"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<script src="{{ url('/') }}/assets/global/js/Plugin/bootstrap-datepicker.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/jt-timepicker.min599c.js?v4.0.2"></script>

<script>
  $(document).ready(function(){
    $('#requestDataTable').DataTable( {
        "iDisplayLength":10,
        "recordsTotal":3615,
        "pagingType": "full_numbers"
    });
    $('#requestAcceptDataTable').DataTable( {
        "iDisplayLength":10,
        "recordsTotal":3615,
        "pagingType": "full_numbers"
    });

    $("#requestDate").datepicker({
        format: 'dd-mm-yyyy',
        startDate: new Date(`{{date('Y-m-d')}}`),
    });

    $("#updateRequestForm").validate({
			rules: {
				trainer_id: "required",
				requestDate: "required",
				requestTime: "required"
			},
			messages: {
				trainer_id: "Trainer is required",
				requestDate: "Date is required",
				requestTime: "Time is required",
      },
		});
    $('#requestUpdateModal').on('hidden.bs.modal', function () {
      $('label.error').remove();
      $('.error').removeClass('error');
    });
  });
  function updatePopup(id,date,trainerId=null){

    if(trainerId){
      $('#requestAction').val('update');
    }else{
      $('#requestAction').val('');
    }

    let url = `{{route('admin.training-request.update',':id')}}`;
    url = url.replace(':id',id);
    $('#updateRequestForm').attr('action', url);
    $('#requestId').val(id);
    $('#trainerId').val(trainerId);
    $("#requestTime").timepicker("setTime",new Date(date))
    $("#requestDate").datepicker("update", new Date(date));
    $('#requestUpdateModal').modal('show');
  }

  function dateChange(){
    let requestDate = $('#requestDate').val();
    let requestTime = $('#requestTime').val();
    let newRequestTime = requestDate+' '+requestTime;
    $('#training_request_date').val(newRequestTime);
  }

</script>
<script>
    function removeSchedule(scheduleId) {
      swal({
        title: "Are you sure?",
        text: "You want to remove this schedule",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
       
    $.ajax({
            url: "{{ route('trainer.schedule.deleteSchedule') }}",
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                scheduleId: scheduleId,
                
            },
            success: function(response) {
               
              if (response.success) {   
               swal(response.success, {
            icon: "success",
            buttons: false,
        });
        setTimeout(() => {
        location.reload();
    }, 1000); 
      }else{

               swal(response.warning, {
            icon: "warning",
            buttons: false,
        });
        setTimeout(() => {
        location.reload();
    }, 1000); 

      }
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
