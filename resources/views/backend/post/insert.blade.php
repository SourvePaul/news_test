@extends('layouts.app')
@section('dashcontent')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

<div class="content-header">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Ad Post</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a>Home</a></li>
          <li class="breadcrumb-item active">Ad post</li>
        </ol>
      </div><!-- /.col -->
    </div><!-- /.row -->
</div>
<div class="modal-body">
    <form action="{{route('store.post')}}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
          <label for="exampleInputEmail1">Heading</label>
          <input type="text" class="form-control" id="exampleInputEmail1" placeholder="এখানে হেডিং লিখুন" name="title" required>
        </div>
        <div class="form-group">
            <label for="exampleInputEmail1">Content</label>
            <textarea id="summernote" name="details" required>
               এখানে  কন্টেন্ট  লিখুন
            </textarea>
        </div>
        <div class="form-group">
          <label for="exampleInputEmail1">Excerpt</label>
			<textarea name="excerpt" class="form-control" id="exampleInputEmail1">এখানে সংক্ষিপ্ত বিবরন লিখুন</textarea>
        </div>
        <div class="form-group">
          <label for="exampleInputEmail1">Thumbnail</label>
          <input type="file" class="form-control" id="exampleInputEmail1" name="thumbnail" required>
          <small>660px X 400px</small>
        </div>

        <div class="form-group">
          <label>Category</label>
          <select class="form-control select2bs4 select2-hidden-accessible" style="width: 100%;" aria-hidden="true" name="cat_id">
           
            <option disabled selected>>==========Choose Category============<</option>
            @foreach ($menu as $menuv)
            <option value="{{$menuv->id}}">{{$menuv->menuname}}</option>
            @endforeach

          </select><span class="select2 select2-container select2-container--bootstrap4 select2-container--below" dir="ltr" data-select2-id="18" style="width: 100%;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-disabled="false" aria-labelledby="select2-2dgh-container"><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
        </div>

        <div class="form-group">
          <label>Sub Category</label>
          <select class="form-control select2bs4 select2-hidden-accessible" style="width: 100%;" name="sub_cat_id" id="subcat_id" aria-hidden="true">
            
            <option disabled selected>>==========Choose Sub Category============<</option>
         

          </select><span class="select2 select2-container select2-container--bootstrap4 select2-container--below" dir="ltr" data-select2-id="18" style="width: 100%;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-disabled="false" aria-labelledby="select2-2dgh-container"><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
        </div>

        <div class="form-group">
          <label for="exampleInputEmail1">Tags</label>
          <input type="text" class="form-control" id="exampleInputEmail1" placeholder="skib al hasan; tamim; musfiq" name="post_tags">
        </div>
        
        <div class="form-group">
          <label for="exampleInputEmail1">Youtube Video Embedded Code</label>
          <textarea name="video_url" class="form-control" id="exampleInputEmail1">
              
          </textarea>
          
        </div>
        
        <div class="form-group">
          <label for="exampleInputEmail1">Author Name</label>
          <input type="text" class="form-control" id="exampleInputEmail1" name="author_name" value="মো: তানজিম হোসেন">
        </div>
        
        <div class="form-group">
          <label for="exampleInputEmail1">Post Date Bangla</label>
         <input type="text" class="form-control" id="exampleInputEmail1" value="মাঘ ৪ ১৪২৮" name="post_date"> 
        </div>
        
        <div class="form-group">
          <label for="exampleInputEmail1">Post Time Bangla</label>
           <input type="text" class="form-control" id="exampleInputEmail1" value="সন্ধ্যা 6:55"  name="post_time">
        </div>
        
        <div class="form-group">
          <div class="custom-control custom-switch">
            <input type="checkbox" class="custom-control-input" id="customSwitchh" value="1" name="headline">
            <label class="custom-control-label" for="customSwitchh">Heading</label>
          </div>
        </div>

        <div class="form-group">
            <div class="custom-control custom-switch">
              <input type="checkbox" class="custom-control-input" id="customSwitch9" value="1" name="popular">
              <label class="custom-control-label" for="customSwitch9">Popular</label>
            </div>
          </div>
          
        <div class="form-group">
            <div class="custom-control custom-switch">
              <input type="checkbox" class="custom-control-input" id="customSwitch85" value="1" name="video_gallery">
              <label class="custom-control-label" for="customSwitch85">Video Gallery</label>
            </div>
          </div>
          
        <div class="form-group">
            <div >
              <select name="publish" id="" class="form-control">
                <option value="2">Published</option>
                <option value="1">Draft</option>
              </select>
            </div>
          </div>


        
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
</div>
     <br>  
     <br>  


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