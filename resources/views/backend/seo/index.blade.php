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

<br>
<br>
<br>

<div class="row">
  <!-- left column -->
  <div class="col-12">
    <!-- general form elements -->
    <div class="card card-primary">
      <div class="card-header">
        <h3>SEO</h3>
      </div>
    <form action="{{route('update.seo',$data->id)}}" method="post" enctype="multipart/form-data">
      @csrf
      <div class="card-body">
      <div class="form-group">
        <label for="exampleInputEmail1">Favicon</label>
        <input type="file" class="form-control" id="exampleInputEmail1" name="image">
        <small>50px X 50px</small>
        <input type="hidden" class="form-control" id="exampleInputEmail1" name="oldimage" value="{{($data->favicon)}}">
      </div>

      <div class="form-group">
        <p>Old Image</p>
        <img src="{{asset($data->favicon)}}" alt="">
      </div>

      <div class="form-group">
        <label for="exampleInputEmail1">Site Title</label>
        <input type="text" class="form-control" id="exampleInputEmail1" name="title"  value="{{$data->site_title}}">
      </div>

      <div class="form-group">
        <label for="exampleInputEmail1">Description</label>
        <input type="text" class="form-control" id="exampleInputEmail1" name="description"  value="{{$data->description}}">
      </div>

      <div class="form-group">
        <label for="exampleInputEmail1">Keyword</label>
        <input type="text" class="form-control" id="exampleInputEmail1" name="keyword"  value="{{$data->keyword}}">
      </div>

      <div class="form-group">
        <label for="exampleInputEmail1">Author</label>
        <input type="text" class="form-control" id="exampleInputEmail1" name="author"  value="{{$data->author}}">
      </div>

      <div class="form-group">
        <label for="exampleInputEmail1">Google site verification</label>
        <input type="text" class="form-control" id="exampleInputEmail1" name="googlesv"  value="{{$data->google_site_verification}}">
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