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
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/bootstrap-table/bootstrap-table.min599c.css?v4.0.2">

<!-- Page -->
<link rel="stylesheet" href="{{ url('/') }}/assets/assets/examples/css/tables/datatable.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/assets/examples/css/advanced/alertify.min599c.css?v4.0.2">
@endsection

@section('content')
<!-- Page -->
<div class="page">
    <div class="page-header">
      <h1 class="page-title">Questions</h1>
      {!! $breadcrumb !!}
      <div class="page-header-actions">
        <a class="btn btn-sm btn-inverse btn-round"  data-target="#importQuestion" data-toggle="modal" href="javascript:void(0)">
          <i class="icon wb-upload" aria-hidden="true"></i>
          <span class="hidden-sm-down">Import Questions</span>
        </a>
      </div>
    </div>

    <div class="page-content">
      @if(Session::has('import_error'))
      <!-- Panel Basic -->
      <div class="panel">
        <header class="panel-heading">
          <div class="panel-actions"></div>
          <h3 class="panel-title" style="color:red">Import Error</h3>
        </header>
        <div class="panel-body">
          <table id="questionErrorTable">
            <thead>
              <tr>
                <th data-field="row">Question No.</th>
                <th data-field="question">Question</th>
                <th data-field="error">Error</th>
              </tr>
            </thead>
            <tbody>
              @foreach(Session::get('import_error') as $key => $error)
              <tr>
                <td>{{$key+1}}</td>
                <td>{{$error['question']}}</td>
                <td>{{$error['error']}}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      <!-- End Panel Basic -->
      @endif
      <!-- Panel Basic -->
      <div class="panel">
        <header class="panel-heading">
          <div class="panel-actions"></div>
          <h3 class="panel-title">Questions</h3>
        </header>
        <div class="panel-body">
          <table class="table table-hover dataTable table-striped w-full" id="storeDataTable">
            <thead>
              <tr>
                <th>#</th>
                <th>Question</th>
                <th>Answer</th>
                <th>Action</th>
              </tr>
            </thead>
            @forelse($questions as $key => $question)
            <tbody class="table-section" data-plugin="tableSection">
              <tr>
                <td class="text-center"><i class="table-section-arrow"></i></td>
                <td>
                  {{$question->question}}
                </td>
                <td>
                  {{$question->questionAnswer->option}}
                </td>
                <td></td>
              </tr>
            </tbody>
            <tbody>
              @forelse($question->options as $key => $option)
              <tr>
                <td></td>
                <td class="font-weight-medium text-success" colspan="3">
                  {{$option->option}}
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="2">
                  No data found
                </td>
              </tr>
              @endforelse
            </tbody>
            @empty
            <tbody>
              <tr>
                <td colspan="4">
                  No data found
                </td>
              </tr>
            </tbody>
            @endforelse
          </table>
          {{ $questions->links('layouts.pagination') }}
        </div>
      </div>
      <!-- End Panel Basic -->
    </div>
    <div class="modal fade" id="importQuestion" aria-hidden="true" aria-labelledby="examplePositionCenter" role="dialog" tabindex="-1">
      <div class="modal-dialog modal-simple modal-center">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
            <h4 class="modal-title">Import Questions</h4>
          </div>
          <div class="modal-body" style="padding-bottom: 0;">
            <form action="{{route('trainer.question.import')}}" method="post" id="requestTrainingForm" enctype="multipart/form-data">
              @csrf
              <div class="row">
                  <div class="form-group col-md-12">
                  <input type="file" name="questions" class="form-control">
                  </div>
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="submit" form="requestTrainingForm" class="btn btn-primary">Import</button>
          </div>
        </div>
      </div>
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
<script src="{{ url('/') }}/assets/global/vendor/bootstrap-table/bootstrap-table.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/bootstrap-table/extensions/mobile/bootstrap-table-mobile.min599c.js?v4.0.2"></script>

<!-- Page -->
<script src="{{ url('/') }}/assets/assets/js/Site.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/asscrollable.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/slidepanel.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/switchery.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/datatables.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/table.min599c.js?v4.0.2"></script>


<script src="{{ url('/') }}/assets/assets/examples/js/tables/datatable.min599c.js?v4.0.2"></script>

<script>
  $(document).ready(function(){
    @if(Session::has('import_error'))
    $("#questionErrorTable").bootstrapTable({height:"200"});
    @endif
  });
</script>
@endsection
