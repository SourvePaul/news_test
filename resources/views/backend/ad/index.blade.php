@extends('layouts.app')
@section('dashcontent')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<br>
<br>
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
      Add Ad
    </button>
</div>

<div class="modal fade" id="modal-xl">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Add Ad</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <form action="{{route('store.ad')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                  <label for="exampleInputEmail1">Heading</label>
                  <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Heading" name="heading" required>
                </div>

                <div class="form-group">
                  <label for="exampleInputEmail1">Ad code</label>
                  <textarea name="adcode" id="" cols="30" rows="10" class="form-control"></textarea>
                     
                </div>


               
                <div class="form-group">
                  <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="customSwitchh" value="1" name="topheader1">
                    <label class="custom-control-label" for="customSwitchh">Top Header 1</label>
                  </div>
                </div>
                <div class="form-group">
                  <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="customSwitchh2" value="1" name="topheader2">
                    <label class="custom-control-label" for="customSwitchh2">Top Header 2</label>
                  </div>
                </div>
                <div class="form-group">
                  <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="customSwitchh3" value="1" name="headsidead1">
                    <label class="custom-control-label" for="customSwitchh3">Heading side ad 1</label>
                  </div>
                </div>
                <div class="form-group">
                  <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="customSwitchh4" value="1" name="headsidead2">
                    <label class="custom-control-label" for="customSwitchh4">Heading side ad 2</label>
                  </div>
                </div>
                <div class="form-group">
                  <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="customSwitchh5" value="1" name="headsidead3">
                    <label class="custom-control-label" for="customSwitchh5">Heading side ad 3</label>
                  </div>
                </div>
                <div class="form-group">
                  <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="customSwitchh45" value="1" name="tirtoad1">
                    <label class="custom-control-label" for="customSwitchh45">Tirto Vroman ad 1</label>
                  </div>
                </div>
                <div class="form-group">
                  <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="customSwitchh46" value="1" name="tirtoad2">
                    <label class="custom-control-label" for="customSwitchh46">Tirto Vroman ad 2</label>
                  </div>
                </div>
                <div class="form-group">
                  <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="customSwitchh6" value="1" name="singlepagead">
                    <label class="custom-control-label" for="customSwitchh6">Single Pagead ad</label>
                  </div>
                </div>

                <div class="form-group">
                  <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="customSwitchh7" value="1" name="catarcivead">
                    <label class="custom-control-label" for="customSwitchh7">Category & subcategory archive Pagead ad</label>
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
              <h3 class="card-title">Data Table</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="example1" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th>Heading</th>
                  <th>Ad Code</th>
                  <th>Action(s)</th>
                  
                </tr>
                </thead>
                <tbody>
               @foreach ($data as $item)
                <tr>
                    <td>{{$item->heading}}</td>
                    <td>{{$item->adcode}}</td>
                    <td class="project-actions">
                      <a class="btn btn-info btn-sm" href="{{ route('edit.ad',$item->id) }}">
                          <i class="fas fa-pencil-alt">
                          </i>
                          Edit
                      </a>
                      <a class="btn btn-danger btn-sm" href="{{ route('delete.ad',$item->id) }}">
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