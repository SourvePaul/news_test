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
    <button type="button" class="btn btn-default" data-toggle="modal" data-target="#modal-default">
      Add Sub Category
    </button>
</div>

<div class="modal fade" id="modal-default">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Add Sub Category</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <form action="{{route('submenu.store')}}" method="post">
                @csrf
                <div class="form-group">
                  <label for="exampleInputEmail1">Sub Category Name</label>
                  <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Enter Sub Category name" name="submenuname" required>    
                </div>

                <div class="form-group">
                  <label for="exampleInputEmail1">Choose Category</label>
                  <select class="form-select" name="menu_id" aria-label="Default select example">
                    <option disabled selected>>======Choose One=======<</option>
                    @foreach ($menudata as $cat)
                    <option value="{{$cat->id}}">{{$cat->menuname}}</option>
                    @endforeach
                  </select>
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
              <h3 class="card-title">Category Data Table</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="example1" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th>Sub Menu Category</th>
                  <th>Category</th>
                  <th>Action(s)</th>
                  
                </tr>
                </thead>
                <tbody>
                @foreach ($subdata as $item)
                <tr>
                    <td>{{$item->submenuname}}</td>
                    <td>{{$item->menuname}}</td>
                  

                    <td class="project-actions">
                      <a class="btn btn-info btn-sm" href="{{route('submenuedit',$item->id)}}">
                          <i class="fas fa-pencil-alt">
                          </i>
                          Edit
                      </a>
                      <a class="btn btn-danger btn-sm" href="{{route('submenudistroy',$item->id)}}">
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



<script>
    $(function () {
      $("#example1").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
      }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
      $('#example2').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
      });
    });
  </script>











  

@endsection