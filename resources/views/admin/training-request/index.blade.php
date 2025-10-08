@extends('layouts.admin')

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

<link rel="stylesheet" href="{{ url('/') }}/assets/jqueryValidation/css/screen.css">
@endsection

@section('content')
<!-- Page -->
<div class="page">
    <div class="page-header">
      <h1 class="page-title">Request List</h1>
      {!! $breadcrumb !!}
    </div>

    <div class="page-content">
      <!-- Panel Basic -->
      <div class="panel">
        <header class="panel-heading">
          <div class="panel-actions"></div>
          <h3 class="panel-title">New Training Request</h3>
        </header>
        <div class="panel-body">
          <table class="table table-hover dataTable table-striped w-full" id="requestDataTable">
            <thead>
              <tr>
                <th>#</th>
                <th>Trainee</th>
                <th>Course</th>
                <th>Store</th>
                <th>Time</th>
                <th>Address</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($trainingRequests as $key => $request)
              <tr>
                <td>{{ $key+1 }}</td>
                <td>{{$request->trainee->first_name}}</td>
                <td>{{$request->course->name}}</td>
                <td>{{$request->store->store_name}}</td>
                <td>{{$request->date_from}}</td>
                <td>{{$request->store->address}}</td>
                <td><button type="button" onclick="updatePopup('{{$request->id}}','{{$request->date_from}}')" class="btn btn-primary"><i class="icon wb-reload" aria-hidden="true"></i> Update</button></td>
              </tr>
              @empty
              <tr>
                <td colspan="7">No data found</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <header class="panel-heading">
          <div class="panel-actions"></div>
          <h3 class="panel-title">Assigned Training Request</h3>
        </header>
        <div class="panel-body">
          <table class="table table-hover dataTable table-striped w-full" id="requestAcceptDataTable">
            <thead>
              <tr>
                <th>#</th>
                <th>Trainee</th>
                <th>Course</th>
                <th>Trainer</th>
                <th>Store</th>
                <th>Time</th>
                <th>Address</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($acceptedRequests as $key => $request)
              <tr>
                <td>{{ $key+1 }}</td>
                <td>{{$request->trainee->first_name}}</td>
                <td>{{$request->course->name}}</td>
                <td>{{$request->trainer->first_name}}</td>
                <td>{{$request->store->store_name}}</td>
                <td>{{$request->date_from}}</td>
                <td>{{$request->store->address}}</td>
                <td><button type="button" onclick="updatePopup('{{$request->id}}','{{$request->date_from}}','{{$request->trainer->id}}')" class="btn btn-primary"><i class="icon wb-reload" aria-hidden="true"></i> Update</button></td>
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

  <div class="modal fade" id="requestUpdateModal" aria-hidden="true" aria-labelledby="examplePositionCenter" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-simple modal-center">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
          <h4 class="modal-title">Update Training Request</h4>
        </div>
        <div class="modal-body" style="padding-bottom: 0;">
          <form action="javascript:void(0)" method="post" id="updateRequestForm">
            @csrf
            <div class="row">
              <input type="hidden" id="requestId">
              <input type="hidden" id="requestAction" name="action">
              <input type="hidden" name="_method" value="PUT">
              <input type="hidden" name="training_request_date" id="training_request_date">
              <div class="col-md-12">
                  <label class="form-control-label" for="trainer">Trainer</label>
                  <select class="form-control" id="trainerId" name="trainer_id">
                    <option value="">Select Trainer</option>
                    @foreach($trainers as $trainer)
                    <option value="{{$trainer->id}}">{{$trainer->first_name}} {{$trainer->last_name}}</option>
                    @endforeach
                  </select>
              </div>
              <div class="row col-md-12">
                <div class="col-md-6">
                    <label class="form-control-label" for="trainer">Date</label>
                    <input type="text" onchange="dateChange()" class="form-control datepair-date datepair-start" id="requestDate" name="requestDate">
                </div>
                <div class="col-md-6">
                    <label class="form-control-label" for="trainer">Time</label>
                    <input type="text" onchange="dateChange()" class="form-control datepair-time datepair-start" data-plugin="timepicker" id="requestTime" name="requestTime">
                </div>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="submit" id="updateRequestBtn" form="updateRequestForm" class="btn btn-primary">Update</button>
        </div>
      </div>
    </div>
  </div>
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
@endsection
