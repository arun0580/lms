@extends('layouts.admin')

@section('pageStyle')

<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/datatables.net-bs4/dataTables.bootstrap4.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/datatables.net-fixedheader-bs4/dataTables.fixedheader.bootstrap4.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/datatables.net-fixedcolumns-bs4/dataTables.fixedcolumns.bootstrap4.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/datatables.net-rowgroup-bs4/dataTables.rowgroup.bootstrap4.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/datatables.net-scroller-bs4/dataTables.scroller.bootstrap4.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/datatables.net-select-bs4/dataTables.select.bootstrap4.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/datatables.net-responsive-bs4/dataTables.responsive.bootstrap4.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/datatables.net-buttons-bs4/dataTables.buttons.bootstrap4.min599c.css?v4.0.2">
<!-- Plugins For This Page -->
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/chartist/chartist.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/jvectormap/jquery-jvectormap.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/chartist-plugin-tooltip/chartist-plugin-tooltip.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/alertify/alertify.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/notie/notie.min599c.css?v4.0.2">

<!-- Page -->
<link rel="stylesheet" href="{{ url('/') }}/assets/assets/examples/css/dashboard/v1.min599c.css?v4.0.2">
<style>
    #widgetOverallViews .failed .small-bar-two .ct-bar {
        stroke: red;
    }
    #widgetOverallViews .ct-series-a .ct-bar {
        stroke: #F44336;
    }
	 #widgetOverallViews .ct-series-b .ct-bar {
        stroke: #11c26d;
    }
	#widgetOverallViews .ct-chart .ct-bar {
    stroke-width: 20px;
	}
	.no-border
	{
		border: none !important;
	}
</style>
@endsection

@section('content')
<!-- Page -->
<div class="page">
    <div class="page-content container-fluid">
        <div class="row" data-plugin="matchHeight" data-by-row="true">
            <div class="col-lg-12">
                <div class="row h-full">
                    <!-- Widget Sale Bar and others go here -->
					
						                                                                       
				<div class="col-lg-3  h-only-lg-p100 h-only-xl-p100">
                        <!-- Widget Sale Bar -->
                        <a href="{{route('admin.store.index')}}">
						<div class="card card-inverse card-shadow bg-indigo-600 white" id="widgetSaleBar">
                            <div class="card-block p-0">
                                <div class="py-25 px-30">
                                    <div class="row no-space">
                                      
                                        <div class="col-6 text-left">
                                            <p class="font-size-30 text-nowrap"><i class="fa-solid fa-shop mr-10"></i>{{ $storeCount }}</p>
                                        </div>
										  <div class="col-6 text-right">
                                            <p style="font-size: 20px;">Stores</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div></a>
                        <!-- End Widget Sale Bar -->
                    </div>
					
					 <div class="col-lg-3  h-only-lg-p100 h-only-xl-p100">
                        <!-- Widget Sale Bar -->
						<a href="{{route('admin.course.index')}}">
                        <div class="card card-inverse card-shadow bg-green-600 white" id="widgetSaleBar">
                            <div class="card-block p-0">
                                <div class="py-25 px-30">
                                    <div class="row no-space">
                                      
                                        <div class="col-6 text-left">
                                            <p class="font-size-30 text-nowrap"><i class="fa-solid fa-chalkboard mr-10"></i>{{ $courseCount }}</p>
                                        </div>
										  <div class="col-6 text-right">
                                            <p style="font-size: 20px;">Courses</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
						</a>
                        <!-- End Widget Sale Bar -->
                    </div>
                    <div class="col-lg-3  h-only-lg-p100 h-only-xl-p100">
                        <!-- Widget Linepoint -->
						<a href="{{route('admin.trainer.index')}}">
                        <div class="card card-inverse card-shadow bg-orange-600 white" id="widgetLinepoint">
                            <div class="card-block p-0">
                                <div class="py-25 px-30">
                                    <div class="row no-space">
                                       
                                        <div class="col-6 text-left">
                                            <p class="font-size-30 text-nowrap"><i class="fa-solid fa-person-chalkboard mr-10"></i></i>{{ $trainerCount }}</p>
                                        </div>
										 <div class="col-6 text-right">
                                            <p style="font-size: 20px;">Trainers</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
						</a>
                        <!-- End Widget Linepoint -->
                    </div>
                    <div class="col-lg-3  h-only-lg-p100 h-only-xl-p100">
                        <!-- Widget Sale Bar -->
						<a href="{{route('admin.trainee.index')}}">
                        <div class="card card-inverse card-shadow bg-purple-600 white" id="widgetSaleBar">
                            <div class="card-block p-0">
                                <div class="py-25 px-30">
                                    <div class="row no-space">
                                      
                                        <div class="col-6 text-left">
                                            <p class="font-size-30 text-nowrap"><i class="fa-solid fa-chalkboard-user mr-10"></i>{{ $traineeCount }}</p>
                                        </div>
										  <div class="col-6 text-right">
                                            <p style="font-size: 20px;">Trainees</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
						</a>
                        <!-- End Widget Sale Bar -->
                    </div>
                   

                    
                </div>
            </div>
                    <div class="col-lg-6">
                        <!-- Widget OVERALL VIEWS -->
                        <div class="card card-shadow card-responsive" id="widgetOverallViews">
                            <div class="card-block p-30">
                                <div class="row pb-30" style="height:calc(100% - 400px);">
                                    <div class="col-sm-4">
                                        <div class="counter counter-md text-left">
                                            <div class="counter-label">RESULT SUMMARY</div>
                                            <div class="counter-number-group text-truncate">
                                                <span class="counter-number red-600">{{ round($passPercentage) }}%</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 pass">
                                        <div class="counter counter-sm text-left inline-block">
                                            <div class="counter-label">Passed</div>
                                            <div class="counter-number-group">
                                                <span class="counter-number passed-cnt">{{ $totalPassed }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 failed">
                                        <div class="counter counter-sm text-left inline-block">
                                            <div class="counter-label">Failed</div>
                                            <div class="counter-number-group">
                                                <span class="counter-number failed-cnt">{{ $totalFailed }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="ct-chart bar-chart h-400"></div>
                            </div>
                        </div>
                        <!-- End Widget OVERALL VIEWS -->
                    </div>
					
					<div class="col-lg-6">
          <!-- Panel Watchlist -->
          <div class="card card-shadow p-30" >
		   <div class="counter counter-md text-left mb-0">
                                            <div class="counter-label  mb-0">RESULT DETAILS</div>
										
                                        </div>
        
            <div class="h-400" >
              <div data-role="container">
                <div data-role="content">
			
                  <table class="table mb-0 dataTable" id="resultDataTable">
                  <thead>
                      <tr>
                        <th class="p-0 py-10 no-border" style="width:30%">Trainee</th>
                        <th  class="p-0 py-10 no-border" style="width:30%">Course</th>
                        <th  class="p-0 py-10 no-border text-center" style="width:20%">Score</th>
						 <th  class="p-0 py-10 no-border text-center" style="width:20%" data-orderable="false"></th>
                      </tr>
                    </thead>
				    <tbody>
                    @foreach ($latestTests as $userId => $courses)
                @foreach ($courses as $courseId => $data)
				 @if(!empty($data['latestTest']->test_status == 'pass'))

                 @php
        $certificateName = 'HFC_Certificate_' . $data['userId'] . '_' . $data['resultid'] . '.pdf';
        $certificatePath = 'certificates/' . $certificateName;
        $certificateUrl = asset('storage/' . $certificatePath);
     @endphp
					<tr>
                          <td class="p-0 py-10" style="width:30%" title="{{ $data['user'] }}">
							{{ strlen($data['user']) > 12 ? substr($data['user'], 0, 12) . '...' : $data['user'] }}
						</td>
                       <td class="p-0 py-10" style="width:30%" title="{{ $data['course'] }}">
							{{ strlen($data['course']) > 20 ? substr($data['course'], 0, 20) . '...' : $data['course'] }}</td>
						 <td class="p-0 py-10 green-600 text-right" style="width:20%"><a class="green-600" title="View Result"  href="{{ route('admin.test.result', ['id' => $data['resultid']]) }}"> {{ $data['testpoint'] }}</a><span class="badge badge-outline badge-success show-badge">Pass</span></td>
						<td class="p-0 py-10 green-600 text-right" style="width:20%"><a class="blue-600" title="Download Certificate" href="{{ $certificateUrl }}" download="{{ $certificateName }}"><i class="fa-solid fa-file-arrow-down mr-5"></i>Download</a></td>
                    </tr>
					 @elseif(!empty($data['latestTest']->test_status == 'fail'))
					  <tr>
                        <td class="p-0 py-10" style="width:30%" title="{{ $data['user'] }}">
							{{ strlen($data['user']) > 12 ? substr($data['user'], 0, 12) . '...' : $data['user'] }}
						</td>
                       <td class="p-0 py-10" style="width:30%" title="{{ $data['course'] }}">
							{{ strlen($data['course']) > 20 ? substr($data['course'], 0, 20) . '...' : $data['course'] }}</td>
						 <td class="p-0 py-10 red-600 text-right" style="width:20%"><a class="red-600" title="View Result"  href="{{ route('admin.test.result', ['id' => $data['resultid']]) }}"> {{ $data['testpoint'] }}</a><span class="badge badge-outline badge-danger show-badge">Fail</span></td>
						<td class="p-0 py-10 green-600 text-right" style="width:20%"><a class="green-600"></td>
                    </tr>
					 @endif
                        <!--<td class="p-0 py-10" style="width:40%">{{ $data['user'] }}</td>
                        <td class="p-0 py-10" style="width:40%">{{ $data['course'] }}</td>
                        @if(!empty($data['latestTest']->test_status == 'pass'))
                        <td class="p-0 py-10 green-600 text-left" style="width:10%"><a class="green-600" title="View Result"  href="{{ route('store.test.result', ['id' => $data['resultid']]) }}"> {{ $data['testpoint'] }}</a><span class="badge badge-success float-right">Passed</span></td>
                        @elseif(!empty($data['latestTest']->test_status == 'fail'))
                        <td class="p-0 py-10 red-600 text-left" style="width:10%"><a class="red-600" title="View Result" href="{{ route('store.test.result', ['id' => $data['resultid']]) }}"> {{ $data['testpoint'] }}</a><span class="badge badge-danger float-right">Failed</span></td>
                        @else
                        <td><td>
                        @endif
						 @if(!empty($data['latestTest']->test_status == 'pass'))
                        <td class="p-0 py-10 green-600 text-left" style="width:20%"><a class="green-600"><i class="fa-solid fa-file mr-5"></i>Download</a></td>
                        @elseif(!empty($data['latestTest']->test_status == 'fail'))
                        <td class="p-0 py-10 red-600 text-left" style="width:20%"></td>
						 @endif
                    </tr>-->
                @endforeach
            @endforeach
                      
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
          <!-- End Panel Watchlist -->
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

<!-- Plugins For This Page -->
<script src="{{ url('/') }}/assets/global/vendor/skycons/skycons599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/chartist/chartist.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/chartist-plugin-tooltip/chartist-plugin-tooltip.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/aspieprogress/jquery-asPieProgress.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/jvectormap/jquery-jvectormap.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/jvectormap/maps/jquery-jvectormap-au-mill-en599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/matchheight/jquery.matchHeight-min599c.js?v4.0.2"></script>

<!-- Page -->
<script src="{{ url('/') }}/assets/assets/js/Site.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/asscrollable.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/slidepanel.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/switchery.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/matchheight.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/jvectormap.min599c.js?v4.0.2"></script>

<script src="{{ url('/') }}/assets/assets/examples/js/dashboard/v1.min599c.js?v4.0.2"></script>

<script>
  $(document).ready(function(){
    $('#resultDataTable').DataTable( {
        "iDisplayLength":8,
        "recordsTotal":3615,
        "pagingType": "simple_numbers",
        "lengthChange": false,
		"info": false, 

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
    $(document).ready(function() {
        $.ajax({
            url: '/admin/course-data',
            method: 'GET',
            success: function(data) {
                console.log('Data fetched successfully:', data); // Debug log to check data
                const labels = data.map(course => course.name);
                const failedData = data.map(course => course.failed_count);
                const passedData = data.map(course => course.passed_count);

                var chartData = {
                    labels: labels,
                    series: [
                        failedData,
                        passedData
                    ]
                };

                var options = {
                    fullWidth: true,
                    chartPadding: {
                        right: 40
                    },
                    axisY: {
                        onlyInteger: true,
                        labelInterpolationFnc: function(value) {
                            return value % 1 === 0 ? value : ''; // Display only integer values
                        }
                    },
                    seriesBarDistance: 25 // Add spacing between bars
                };

                new Chartist.Bar('.ct-chart', chartData, options);
            },
            error: function(xhr, status, error) {
                console.error('Error fetching data:', error);
            }
        });
    });
</script>
@endsection
