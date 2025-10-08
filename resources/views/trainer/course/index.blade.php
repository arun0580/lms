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
<link rel="stylesheet" href="{{ url('/') }}/assets/assets/examples/css/advanced/alertify.min599c.css?v4.0.2">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
@endsection

@section('content')
<!-- Page -->
<div class="page">
    <div class="page-header">
      <h1 class="page-title">Course List</h1>
      {!! $breadcrumb !!}
	    <div class="page-header-actions">
        <a class="btn btn-sm btn-inverse btn-round" href="{{route('trainer.course.create')}}">
          <i class="icon wb-upload" aria-hidden="true"></i>
          <span class="hidden-sm-down">Create Course</span>
        </a>
      </div>
    </div>

    <div class="page-content">
      <!-- Panel Basic -->
      <div class="panel">
        <header class="panel-heading">
          <div class="panel-actions"></div>
          <h3 class="panel-title">Course Details</h3>
        </header>
        <div class="panel-body">
          <table class="table table-hover dataTable table-striped w-full" id="storeDataTable">
            <thead>
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Min. Pass Score (%)</th>
                <th>Author</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($courses as $key => $course)
              <tr>
                <td>{{ $key+1 }}</td>
                <td><img style="width:50px;height:50px;object-fit:contain;" src="{{$course->thumbnail->path}}" alt=""> {{$course->name}}</td>
                <td>{{$course->pass_point}}</td>
                <td>{{$course->author->first_name}}</td>
                <td>
                @if($course->author->id == Auth::user()->id)
                  <span><a href="{{route('trainer.course.edit',$course->id)}}" class="btn"><i class="wb-edit" title="Update"></i></a></span>
                <span><a href="javascript:void(0)" onclick="removeCourse('{{$course->id}}')" class="btn removicon"><i class="fa fa-trash " title="Remove"></i></a></span>
                <span><a href="{{route('trainer.course.show',$course->id)}}" class="btn"><i class="fa fa-eye " title="View Details"></i></a></span>
                @endif
              </td>
              </tr>
              @empty
              <tr>
                <td colspan="5">No data found</td>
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
    function removeCourse(courseId) {
      swal({
        title: "Are you sure?",
        text: "You want to remove this course",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
       
    $.ajax({
            url: "{{ route('trainer.course.deleteCourse') }}",
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                courseId: courseId,
                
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
