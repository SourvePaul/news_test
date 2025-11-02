@extends('layouts.app')
@section('dashcontent')
<div class="content-header">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Update Sub Menu</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Update Sub Menu</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
  </div>
    <div class="row">
        <div class="col-12">
            <form action="{{route('update',$data->id)}}" method="post">
                @csrf
                <div class="form-group">
                  <label for="exampleInputEmail1">Sub Menu Name</label>
                  <input type="text" class="form-control" placeholder="Enter menu name" name="submenuname" value="{{$data->submenuname}}">
                  
                </div>

                <div class="form-group">
                    <label for="exampleInputEmail1">Choose Category</label>
                    <select class="form-select" name="menu_id" aria-label="Default select example">
                      <option disabled selected>>======Choose One=======<</option>
                      @foreach ($menudata as $cat)
                      <option value="{{$cat->id}}" <?php if($cat->id == $data->menu_id) echo"selected"; ?>>{{$cat->menuname}}</option>
                      @endforeach
                    </select>
                  </div>
 
                <button type="submit" class="btn btn-primary">Update</button>
              </form>
        </div>
    </div>

@endsection