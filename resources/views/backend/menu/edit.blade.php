@extends('layouts.app')
@section('dashcontent')
<div class="content-header">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Update Category</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Update Menu</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
  </div>
    <div class="row">
        <div class="col-12">
            <form action="{{route('update',$data->id)}}" method="post">
                @csrf
                <div class="form-group">
                  <label for="exampleInputEmail1">Menu Name</label>
                  <input type="text" class="form-control" placeholder="Enter menu name" name="menuname" value="{{$data->menuname}}">
                  
                </div>
                
                  <div class="form-group">
        <div class="custom-control custom-switch">
          <input type="checkbox" class="custom-control-input" id="customSwitchh" value="1" name="subm"
          <?php
          if($data->subm == 1){
            echo"checked";
          }
          ?>
          >
          <label class="custom-control-label" for="customSwitchh">Dropdown Menu</label>
        </div>
      </div>
 
                <button type="submit" class="btn btn-primary">Update</button>
              </form>
        </div>
    </div>

@endsection