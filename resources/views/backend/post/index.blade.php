@extends('layouts.app')
@section('dashcontent')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<br> <br>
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

<div class="card-body">
    <button type="button" class="btn btn-default" data-toggle="modal" >
     <a href="{{route('insert.post')}}">Add Post</a>
    </button>
</div>



  

  <!-- Main content -->
<section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Post Data Table</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="example1" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th>Image</th>
                  <th>Heading</th>
                  <th>Category</th>
                  <th>Published Date</th>
                  <th>Action(s)</th>
                  
                </tr>
                </thead>
                <tbody>
                @foreach ($postdata as $item)
                @php
                    $slug=preg_replace('/\s+/u', '-', trim($item->title));
                    $videoslug=preg_replace('/\s+/u', '-', trim($item->title));
                @endphp
                <tr>
                    <td><img src="{{asset($item->thumbnail)}}" alt="" width="100px" height="auto"></td>
                    @if ($item->video_gallery == 1)
                     <td><a href="{{ URL::to('view-video/'.$item->id.'/'.$videoslug) }}" target="_blank">{{$item->title}}</a></td>
                    @else
                        <td><a href="{{ URL::to('view-post/'.$item->id.'/'.$slug) }}" target="_blank">{{$item->title}}</a></td>
                    @endif
                    
                    <td>{{$item->menuname}}</td>
                 
                    
                    
                    <td>{{$item->post_date}} || {{$item->post_time}}</td>
                    <td class="project-actions">
                      <a class="btn btn-info btn-sm" href="{{ route('edit.post',$item->id) }}">
                          <i class="fas fa-pencil-alt">
                          </i>
                          Edit
                      </a>
                      <a class="btn btn-danger btn-sm" href="{{ route('delete.post',$item->id) }}">
                          <i class="fas fa-trash">
                          </i>
                          Delete
                      </a>
                  </td>
                    
                    
                  </tr>    
                @endforeach

             
              
               
              </table>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->

    
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
  </section>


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