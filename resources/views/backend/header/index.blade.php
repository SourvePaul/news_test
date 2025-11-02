@extends('layouts.app')
@section('dashcontent')

<br>
<br>

<div class="row">
  <br>
<br>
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

<br>
<br>
<br>

<div class="row">
  <!-- left column -->
  <div class="col-12">
    <!-- general form elements -->
    <div class="card card-primary">
      <div class="card-header">
        <h3>Header</h3>
      </div>
    <form action="{{route('update.header',$data->id)}}" method="post" enctype="multipart/form-data">
      @csrf
      <div class="card-body">
      <div class="form-group">
        <label for="exampleInputEmail1">Logo</label>
        <input type="file" class="form-control" id="exampleInputEmail1" name="logo">
        <small>220px X 76px</small>
        <input type="hidden" class="form-control" id="exampleInputEmail1" name="oldimage" value="{{$data->logo}}">
      </div>

      <div class="form-group">
        <p>Logo</p>
        <img src="{{asset($data->logo)}}" alt="">
      </div>

      <div class="form-group">
        <label for="exampleInputEmail1">Facebook URL</label>
        <input type="text" class="form-control" id="exampleInputEmail1" name="facebook"  value="{{$data->facebook}}">
      </div>

      <div class="form-group">
        <label for="exampleInputEmail1">Twitter URL</label>
        <input type="text" class="form-control" id="exampleInputEmail1" name="twitter"  value="{{$data->twitter}}">
      </div>


      <div class="form-group">
        <label for="exampleInputEmail1">Youtube</label>
        <input type="text" class="form-control" id="exampleInputEmail1" name="youtube"  value="{{$data->youtube}}">
      </div>

      <div class="form-group">
        <label for="exampleInputEmail1">Instagram</label>
        <input type="text" class="form-control" id="exampleInputEmail1" name="instagram"  value="{{$data->instagram}}">
      </div>

      <div class="form-group">
        <label for="exampleInputEmail1">facebook Enbedded code</label>
        <textarea name="fbembed" class="form-control" id="" cols="30" rows="10">{{$data->fbembed}}</textarea> 
      </div>


      <button type="submit" class="btn btn-primary">Submit</button>
    </div>
    </form>

  </div>

</div>
</div>

  <br>
  <br>
  <br>



@endsection