@extends('layouts.trainer')

@section('pageStyle')

<!-- Page -->
<link rel="stylesheet" href="{{ url('/') }}/assets/assets/examples/css/forms/layouts.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/blueimp-file-upload/jquery.fileupload.min599c.css?v4.0.2">
<link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/dropify/dropify.min599c.css?v4.0.2">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

@section('content')
<!-- Page -->
<div class="page">
    <div class="page-header">
      <h1 class="page-title">Edit Course</h1>
      {!! $breadcrumb !!}
    </div>

    <div class="page-content">
      <div class="panel">
        <div class="panel-body container-fluid">
          <div class="row row-lg">
            <div class="col-md-12">
                <form method="POST" action="{{route('trainer.course.update',$course->id)}}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <!-- Example Basic Form (Form grid) -->
                    <div class="example-wrap">
                        <h4 class="example-title">Edit Course</h4>
                        <div class="example">
                            <div class="form-group">
                                <label class="form-control-label" for="courseName">Course Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="courseName" name="name" placeholder="Course Name" autocomplete="off"  value="{{ old('name', $course->name) }}"/>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="row row-lg">
                                <div class="col-xl-4 col-md-4">
                                    <div class="example-wrap @error('image') is-invalid @enderror">
                                        <label class="form-control-label" for="courseName">Course Image</label><span class="label-info-span">[ Only .png and .jpg allowed. Max. file size 2MB ]
                                        <div class="example">
                                        <input type="file" id="courseThumb" name="image" data-plugin="dropify" data-default-file="{{$course->thumbnail->path}}" value="{{$course->thumbnail->path}}"/>
                                        <input type="hidden" id="thumbId" name="thumbId" value="{{$course->thumbnail->id}}"/>
                                        </div>
                                    </div>
                                    @error('image')<div class="invalid-feedback" style="display: inline-block;">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-xl-4 col-md-4">
                                    <div class="example-wrap @error('courseFiles') is-invalid @enderror">
                                        <label class="form-control-label" for="courseName">Course File</label><span class="label-info-span">[ Only .mp4 and .web allowed. Max. file size 200MB ]</span>
                                        <div class="example">
                                            <input type="file" id="courseFiles" name="courseFiles"  data-plugin="dropify" data-default-file="{{$course->files[0]->path}}" value="{{$course->files[0]->path}}"/>
                                            <input type="hidden" id="fileId" name="fileId"  value="{{$course->files[0]->id}}"/>
                                        </div>
                                    </div>
                                    @error('courseFiles')<div class="invalid-feedback" style="display: inline-block;">{{ $message }}</div>@enderror
                                    @error('courseFiles.*')<div class="invalid-feedback" style="display: inline-block;">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-xl-4 col-md-4">
                                    <div class="example-wrap @error('questions') is-invalid @enderror">
                                        <label class="form-control-label" for="questions">Import Questions </label><span class="label-info-span">[<a href="{{ asset('HNO-LMS-Questions-Import.csv') }}" class="mt-2">  Download Sample CSV File </a>]</span>
                                        <div class="example">
                                            <input type="file" id="questions" name="questions"  data-plugin="dropify" data-default-file=""/>
                                        </div>
                                    </div>
                                    @error('questions')<div class="invalid-feedback" style="display: inline-block;">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </div>
                    </div>
                </form>
                <!-- End Example Basic Form (Form grid) -->
            </div>
          </div>
        </div>
      </div>
    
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
            <tbody>
            @forelse($questions as $key => $question)
              <tr>
                <td>{{ $key+1 }}</td>
                <td>{{$question->question}}</td>
                <td>{{$question->questionAnswer->option}}</td>
                <td><span><a href="javascript:void(0)" onclick="removeQuestion('{{$question->id}}')" class="btn removicon"><i class="fa fa-trash " title="Remove"></i></a></span></td>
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
<script src="{{ url('/') }}/assets/global/vendor/jquery-placeholder/jquery.placeholder599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/jquery-ui/jquery-ui.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/blueimp-tmpl/tmpl.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/blueimp-canvas-to-blob/canvas-to-blob.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/blueimp-load-image/load-image.all.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/blueimp-file-upload/jquery.fileupload599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/blueimp-file-upload/jquery.fileupload-process599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/blueimp-file-upload/jquery.fileupload-image599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/blueimp-file-upload/jquery.fileupload-audio599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/blueimp-file-upload/jquery.fileupload-video599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/blueimp-file-upload/jquery.fileupload-validate599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/blueimp-file-upload/jquery.fileupload-ui599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/vendor/dropify/dropify.min599c.js?v4.0.2"></script>

<!-- Page -->
<script src="{{ url('/') }}/assets/assets/js/Site.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/asscrollable.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/slidepanel.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/switchery.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/jquery-placeholder.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/asscrollable.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/slidepanel.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/switchery.min599c.js?v4.0.2"></script>
<script src="{{ url('/') }}/assets/global/js/Plugin/dropify.min599c.js?v4.0.2"></script>

<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>


<script>
(function(document, window, $) {
    'use strict';

    var Site = window.Site;
    $(document).ready(function() {
        Site.run();
    });
})(document, window, jQuery);
</script>

<script>
    function removeQuestion(questionId) {
      swal({
        title: "Are you sure?",
        text: "You want to remove this question",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {

        var url = '{{ route("trainer.question.destroy", ":id") }}';
        url = url.replace(':id', questionId);
       
    $.ajax({
            url: url,
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}',
            },
            success: function(response) {
                if(response.success) {
               swal("The question has been deleted!", {
            icon: "success",
        }).then(() => {
            location.reload();
        });
    }
            },
            error: function(xhr) {
             // alert('Error: ' + xhr.responseJSON.message);
              
                swal('Error: ' + xhr.responseJSON.message, {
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
