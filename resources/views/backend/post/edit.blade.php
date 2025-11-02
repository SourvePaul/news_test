@extends('layouts.app')
@section('dashcontent')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
@php
    	$submenu=DB::table('submenu')->where('menu_id',$post->cat_id)->get();
@endphp
<div class="content-header">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Update Post</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">Update post</li>
        </ol>
      </div><!-- /.col -->
    </div><!-- /.row -->
</div>
<form action="{{ route('update.post',$post->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
      <label for="exampleInputEmail1">Heading</label>
      <input type="text" class="form-control" id="exampleInputEmail1" value="{{$post->title}}" name="title" required>
    </div>
    <div class="form-group">
        <label for="exampleInputEmail1">Content</label>
        <textarea id="summernote" name="details" required>
          {{$post->details}}
        </textarea>
    </div>
    <div class="form-group">
          <label for="exampleInputEmail1">Excerpt</label>
			<textarea name="excerpt" class="form-control" id="exampleInputEmail1">
			{{$post->excerpt}}
          </textarea>
     </div>
    <div class="form-group">
      <label for="exampleInputEmail1">Thumbnail</label>
      <input type="file" class="form-control" id="exampleInputEmail1" name="thumbnail">
      <small>660px X 400px</small>
    </div>

    <div class="col-lg-6">
      <label for="exampleInputFile">Old Image</label><br>
      <img src="{{ asset($post->thumbnail) }}" style="height: 450px; width: auto;">
      <input type="hidden" name="oldimage" value="{{ $post->thumbnail }}">
      <input type="hidden" name="oldwatermark" value="{{ $post->watermark }}">
  </div>
  <br>

    <div class="form-group">
      <label>Category</label>
      <select class="form-control select2bs4 select2-hidden-accessible" style="width: 100%;" aria-hidden="true" name="cat_id">
       
        <option disabled selected>>==========Choose Category============<</option>
        @foreach ($menu as $menuv)
        <option value="{{$menuv->id}}"
          <?php if ($menuv->id == $post->cat_id) {
            echo "selected";
         } ?>
          >{{$menuv->menuname}}</option>
        @endforeach

      </select><span class="select2 select2-container select2-container--bootstrap4 select2-container--below" dir="ltr" data-select2-id="18" style="width: 100%;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-disabled="false" aria-labelledby="select2-2dgh-container"><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
    </div>

    <div class="form-group">
      <label>Sub Category</label>
      <select class="form-control select2bs4 select2-hidden-accessible" style="width: 100%;" name="sub_cat_id" id="subcat_id" aria-hidden="true">
        @foreach ($submenu as $submenuv)
        <option disabled selected>>==========Choose Sub Category============<</option>
        <option value="{{$submenuv->id}}"
          <?php if ($submenuv->id == $post->sub_cat_id) {
            echo "selected";
         } ?>
          >{{$submenuv->submenuname}}</option>
        @endforeach
     

      </select><span class="select2 select2-container select2-container--bootstrap4 select2-container--below" dir="ltr" data-select2-id="18" style="width: 100%;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-disabled="false" aria-labelledby="select2-2dgh-container"><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
    </div>
                <div class="form-group">
                  <label for="exampleInputEmail1">Author Name</label>
                  <input type="text" class="form-control" id="exampleInputEmail1" value="{{$post->author_name}}"  name="author_name">
                </div>
    <div class="form-group">
      <label for="exampleInputEmail1">Tags</label>
      <input type="text" class="form-control" id="exampleInputEmail1" value="{{$post->post_tags}}" name="post_tags">
    </div>
    
    
                    <div class="form-group">
                  <label for="exampleInputEmail1">Youtube Video Embedded Code</label>
                  <textarea name="video_url" class="form-control" id="exampleInputEmail1">
                      {{$post->video_url}}
                  </textarea>
                  
                </div>
     
    
                <div class="form-group">
                  <label for="exampleInputEmail1">Post Date Bangla</label>
                  <input type="text" class="form-control" id="exampleInputEmail1" name="post_date" value="{{$post->post_date}}">
                </div>
                
                <div class="form-group">
                  <label for="exampleInputEmail1">Post Time Bangla</label>
                  <input type="text" class="form-control" id="exampleInputEmail1" value="{{$post->post_time}}" name="post_time">
                </div>

    <div class="form-group">
        <div class="custom-control custom-switch">
          <input type="checkbox" class="custom-control-input" id="customSwitchh" value="1" name="headline"
          <?php
          if($post->headline == 1){
            echo"checked";
          }
          ?>
          >
          <label class="custom-control-label" for="customSwitchh">heading</label>
        </div>
      </div>

    <div class="form-group">
        <div class="custom-control custom-switch">
          <input type="checkbox" class="custom-control-input" id="customSwitch9" value="1" name="popular"
          <?php
            if($post->popular == 1){
              echo"checked";
            }
            ?>
          >
          <label class="custom-control-label" for="customSwitch9">Popular</label>
        </div>
      </div>
      
      <div class="form-group">
                    <div class="custom-control custom-switch">
                      <input type="checkbox" class="custom-control-input" id="customSwitch85" value="1" name="video_gallery" <?php
            if($post->video_gallery == 1){
              echo"checked";
            }
            ?> >
                      <label class="custom-control-label" for="customSwitch85">Video Gallery</label>
                    </div>
     </div>

        <div class="form-group">
            <div >
              <select name="publish" id="" class="form-control">
                <option value="2" <?php
            if($post->publish == 2){
              echo"selected";
            }
            ?>>Published</option>
                <option value="1" <?php
            if($post->publish == 1){
              echo"selected";
            }
            ?>>Draft</option>
              </select>
            </div>
          </div>
    
    <button type="submit" class="btn btn-primary">Submit</button>
  </form>
       

  <script type="text/javascript">
    $(document).ready(function() {
          $('select[name="cat_id"]').on('change', function(){
              var cat_id = $(this).val();
              if(cat_id) {
                  $.ajax({
                      url: "{{  url('/get/subcat/') }}/"+cat_id,
                      type:"GET",
                      dataType:"json",
                      success:function(data) {
                         $("#subcat_id").empty();
                               $.each(data,function(key,value){
                                   $("#subcat_id").append('<option value="'+value.id+'">'+value.submenuname+'</option>');
                               });
                      },
                     
                  });
              } else {
                  alert('danger');
              }
 
          });
      });
 
 </script>


@endsection