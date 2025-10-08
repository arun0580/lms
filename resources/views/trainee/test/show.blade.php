@extends('layouts.trainee')

@section('pageStyle')
<style>
.list-group-item {
  padding: .1rem 1.25rem;
}
</style>
@endsection

@section('content')
<!-- Page -->
<div class="page">
    <div class="page-header pb-0">
      <h1 class="page-title">{{$test->course->name}} Test</h1>
      <div class="page-header-actions">
      <a class="btn btn-success  btn-round"  href="javascript:void(0)">
      <i class="fa-solid fa-graduation-cap"></i>
          <span>Min. Pass Score : {{$test->course->pass_point}}%</span>
        </a>
        <a class="btn btn-warning  btn-round" href="javascript:void(0)">
          <i class="icon wb-time" aria-hidden="true"></i>
          <span id="testCounter"></span>
        </a>
      </div>
	  <p class="badge badge-info badge-outline badge-lg mt-20">To attain the course completion certificate, you must achieve a minimum score of {{$test->course->pass_point}}%.</p>
    </div>

    <div class="page-content container-fluid">
      <div class="row">
	  <!-- 
        <div class="col-xl-3 col-md-4">
    
          <div class="panel">
            <div class="panel-body">
              <div class="list-group faq-list" role="tablist">
                @foreach ($questions as $key => $question)
                <a class="list-group-item list-group-item-action @if($key==0) active @endif" href="javascript:void(0)" data-tab="custom" data-target="question-{{$key+1}}" role="tab">Question {{$key+1}}</a>
                @endforeach
              </div>
            </div>
          </div>
           
        </div>-->

        <div class="col-lg-12 col-md-12">
          <!-- Panel -->
          <div class="panel">
            <input type="hidden" id="testStatus" @if($counter == env('TEST_QUESTION_NUMBER',12)) value="not-started" @else value="started"@endif>
            
            <div class="panel-body">
            <form method="POST" action="{{route('trainee.test.processTestResult',$test->id)}}" id="testForm">
                @csrf
              <div class="tab-content">
                @foreach ($questions as $key => $question)
                <!-- question -->
                <div class=" tab-pane tab-pane-custom animation-fade @if($key==0) active @endif" id="question-{{$key+1}}" role="tabpanel">
                  <div class="panel-group panel-group-simple panel-group-continuous" id="accordion2"
                    aria-multiselectable="true" role="tablist">
                    <!-- Question -->
                    <div class="panel">
                      <div class="row">
                      <div class="col-md-12">
                        <!-- Example Radios -->
                        <div class="example-wrap px-20">
                            <p class="question">{{$key+1}}) {{$question->question}}</p>
							@php
								$letters = ['A', 'B', 'C', 'D'];
								$optionIndex = 0;
							@endphp
                            @foreach ($question->options as $option)
							@php
								$letter = $letters[$optionIndex];
								$optionIndex++;
							@endphp
									  <!--<div class="radio-custom radio-primary answer-input"> -->
							  <div class="answer-input mb-15">
                                <input type="radio" name="question[{{$question->id}}]" id="questionOption{{$option->id}}" name="inputRadios" value="{{$option->id}}">
                                <label for="questionOption{{$option->id}}">
								
								<span class="answer-option-number">{{ $letter }}</span>
                                <span>{{$option->option}}</span>
								</label>
                            </div>
                            @endforeach
                        </div>
                        <div class="px-20">
                            @if($key!=0)
                            <a href="javascript:void(0)" data-tab="custom" data-target="question-{{$key}}" style="float: left;"><button type="button" class="btn btn-round btn-warning btn-pill-left" style="width:100px;padding:5px;">Previous</button></a>
                            @endif

                            @if($key!=count($questions)-1)
                            <a href="javascript:void(0)" data-tab="custom" data-target="question-{{$key+2}}" style="float: right;"><button type="button" class="btn btn-round btn-primary btn-pill-right" style="width:100px;padding:5px;">Next</button></a>
                            @else
                            <a href="javascript:void(0)" style="float: right;"><button type="button" id="testFinishButton" class="btn btn-success btn-round btn-pill-right" style="width:100px;padding:5px;">Finish</button></a>
                            @endif
                        </div>
                        </div>
                      </div>
                    </div>
                    <!-- End Question -->
                  </div>
                </div>
                <!-- End question -->
                @endforeach
              </div>
            </form>
            </div>
          </div>
          <!-- End Panel -->
        </div>
      </div>
    </div>
    <!-- Modal -->
    <div class="modal fade modal-fill-in" id="startTestModel" aria-hidden="false" aria-labelledby="exampleFillIn" role="dialog" tabindex="-1">
        <div class="modal-dialog modal-simple">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="row" style=" display: block;text-align: center;">
                        <button id="startTestButton" class="btn btn-lg btn-success">Start Test</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Modal -->
  </div>
  @endsection


@section('pageScripts')
<!-- Plugins For This Page -->

<!-- Page -->
<script src="{{ url('/') }}/assets/assets/js/Site.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/asscrollable.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/slidepanel.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/switchery.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/assets/examples/js/pages/faq.min599c.js?v4.0.2"></script>

<script src="{{ url('/') }}/assets/countdownTimer/jquery.countdownTimer.js"></script>

<script>
    $(document).ready(function(){
        $('a[data-tab="custom"]').click(function(){
            let target = $(this).data('target');
            $('a[data-tab="custom"]').removeClass('active');
            $(`a[data-target="${target}"]`).addClass('active');
            $('.tab-pane-custom').removeClass('active');
            $('#'+target).addClass('active');
        });
        @if($counter == env('TEST_QUESTION_NUMBER',12))
        $('#startTestModel').modal({backdrop: 'static', keyboard: false}, 'show');
        @else
        $("#testCounter").countdowntimer({
            minutes : {{$counter}},
            size : "lg",
            timeUp : timeIsUp
        });
        @endif
        $('#startTestButton').click(function(){
            $.ajax({
                url: "{{route('trainee.test.update',$test->id)}}",
                method: 'PUT',
                dataType: 'json',
                data: {
                    _token: "{{ csrf_token() }}",
                    status: 'start',
            },
            success: function(data){
                let counter = data.counter;
                $('#testStatus').val('started');
                $('#startTestModel').modal('hide');
                $("#testCounter").countdowntimer({
                    minutes : {{env('TEST_QUESTION_NUMBER',12)}},
                    size : "lg",
                    timeUp : timeIsUp
                });
            }});
            
        });
        $('#testFinishButton').click(function(){
            $('#testStatus').val('finished');
            $('#testForm').submit();
        });
        
    });

    window.onbeforeunload = function() {
        let testStatus = document.getElementById('testStatus').value;
        if(testStatus=='started'){
            return "Information you’ve entered may not be saved";
        }
    }

    function timeIsUp(){
        $.ajax({
            url: "{{route('trainee.test.update',$test->id)}}",
            method: 'PUT',
            dataType: 'json',
            data: {
                _token: "{{ csrf_token() }}",
                status: 'finished',
        },
        success: function(data){
            let counter = data.counter;
            $('#testStatus').val('finished');
            $('#testForm').submit();
        }});
    }

</script>

@endsection
