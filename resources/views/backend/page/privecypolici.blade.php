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
        <h3>Privacy Policy Page <small>(Url: https://yoursitename.com/privacy-policy)</small></h3>
      </div>
    <form action="{{route('update.privacypolicy',$data->id)}}" method="post" enctype="multipart/form-data">
      @csrf
      <div class="card-body">
      <div class="form-group">
        <label for="exampleInputEmail1">Page Name</label>
        <input type="text" class="form-control" id="exampleInputEmail1" name="heading" value="{{$data->heading}}">
      </div>

      <div class="form-group">
        <label for="exampleInputEmail1">Contact</label>
        <textarea id="summernote" name="content" required>
            {{$data->content}}
         </textarea>
      </div>

      <button type="submit" class="btn btn-primary">Upadte</button>
    </div>
    </form>

  </div>

</div>
</div>

  <br>
  <br>
  <br>



@endsection