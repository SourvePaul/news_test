@extends('layouts.app')
@section('dashcontent')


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



  <!-- Main content -->
<section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
         
            <form action="{{route('update.page',$data->id)}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                  <label for="exampleInputEmail1">Heading</label>
                  <input type="text" class="form-control" value="{{$data->pageheading}}" name="singleheading" >
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Content</label>
                    <textarea id="summernote" name="singlecontent" required>
                       {!!$data->pagecontent!!}
                    </textarea>
                </div>

                <div class="form-group">
                    <label for="exampleInputEmail1">Published Mode</label>
                    <div class="custom-control custom-switch">
                      <input type="checkbox" class="custom-control-input" id="customSwitch1" value="1" name="status" @if ($data->status == 1)
                      checked
                      @else
                          
                      @endif >
                      <label class="custom-control-label" for="customSwitch1"></label>
                    </div>
                  </div>
              
                
                <button type="submit" class="btn btn-primary">Update</button>
              </form>
    
          <!-- /.card -->

    
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
  </section>







@endsection