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


<div class="card-body">
    <button type="button" class="btn btn-default" data-toggle="modal" data-target="#modal-xl">
      Make Single Page
    </button>
</div>

<div class="modal fade" id="modal-xl">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Make Single Page</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <form action="{{route('store.page')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                  <label for="exampleInputEmail1">Heading</label>
                  <input type="text" class="form-control" placeholder="এখানে হেডিং লিখুন" name="singleheading" required>
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Content</label>
                    <textarea id="summernote" name="singlecontent" required>
                       এখানে  কন্টেন্ট  লিখুন
                    </textarea>
                </div>

                <div class="form-group">
                    <label for="exampleInputEmail1">Published Mode</label>
                    <div class="custom-control custom-switch">
                      <input type="checkbox" class="custom-control-input" id="customSwitch1" value="1" name="status">
                      <label class="custom-control-label" for="customSwitch1"></label>
                    </div>
                  </div>
              
                
                <button type="submit" class="btn btn-primary">Submit</button>
              </form>
        </div>
        <div class="modal-footer justify-content-between">
          
          
        </div>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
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
                  <th>Page Name</th>
                  <th>Status</th>
                  <th>Action(s)</th>
                  
                </tr>
                </thead>
                <tbody>
                
               


                    @foreach ($data as $item)
                    @php
                    $slug=preg_replace('/\s+/u','-',trim($item->pageheading));
                @endphp
                   <tr>
                    <td>{{$item->pageheading}}</td>           
                    
                    @if ($item->status == 1)
                    <td><span class="badge bg-success">Published</span> </td>
                    @else
                   <td> <span class="badge bg-danger">Draft</span></td>
                    @endif
                    
                    <td class="project-actions">

                     
                      
                      <a class="btn btn-danger btn-sm" href="{{URL::to('view-page/'.$item->id.'/'.$slug)}}" target="_blank">
                          <i class="fas fa-eye">
                          </i>
                          view
                      </a>
                      <a class="btn btn-danger btn-sm" href="{{route('edit.page',$item->id)}}">
                          <i class="fas fa-pencil-alt">
                          </i>
                          Edit
                      </a>
                      <a class="btn btn-danger btn-sm" href="{{route('delete.page',$item->id)}}">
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







@endsection