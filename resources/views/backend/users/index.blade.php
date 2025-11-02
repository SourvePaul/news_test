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


<div class="row">
  <!-- left column -->
  <div class="col-12">
    <!-- general form elements -->
    <div class="card card-primary">
      <div class="card-header">
        <h3>Update Admin User Info</h3>
      </div>
    <form action="{{route('update.user',$usersdata->id)}}" method="post" enctype="multipart/form-data">
      @csrf
      <div class="card-body">
      <div class="form-group">
        <label for="exampleInputEmail1">Name</label>
        <input type="text" class="form-control" id="exampleInputEmail1" name="name" value="{{$usersdata->name}}">
      </div>

      <div class="form-group">
        <label for="exampleInputEmail1">Email</label>
        <input type="text" class="form-control" id="exampleInputEmail1" name="email" value="{{$usersdata->email}}">
      </div>

      <div class="form-group">
        <label for="exampleInputEmail1">password encrypted</label>
        <input type="text" class="form-control" id="exampleInputEmail1" name="password" value="{{$usersdata->password}}">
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