@extends('layouts.app')
@section('dashcontent')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

<div class="row">
    <div class="col-12">
    @if(session()->has('message'))
<div class="alert alert-success">
    {{ session()->get('message') }}
</div>
@endif
@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
    </div>
</div>


<div class="container">
    <div class="row">
        <div class="col-6">
            <form action="{{route('update.footer',$data->id)}}" method="post" enctype="multipart/form-data">
                @csrf
               
                <div class="form-group">
                    <label for="exampleInputEmail1">Section one</label><br>
                    <textarea name="section1" rows="4" cols="50">{{$data->section1}}</textarea>
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail2">Section Two</label><br>
                    <textarea  name="section2" rows="4" cols="50">{{$data->section2}}</textarea>
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Section Three</label><br>
                    <textarea name="section3" rows="4" cols="50">{{$data->section3}}</textarea>
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Footer Text</label><br>
                    <textarea name="footertext" rows="4" cols="50">{{$data->footertext}}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Submit</button>
              </form>
        </div>
    </div>
</div>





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