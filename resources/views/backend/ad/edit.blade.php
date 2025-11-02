@extends('layouts.app')
@section('dashcontent')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

<div class="content-header">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Update ad</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">Update ad</li>
        </ol>
      </div><!-- /.col -->
    </div><!-- /.row -->
</div>
<form action="{{ route('update.ad',$editad->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
      <label for="exampleInputEmail1">Heading</label>
      <input type="text" class="form-control" id="exampleInputEmail1" value="{{$editad->heading}}" name="heading" required>
    </div>

    
    <div class="form-group">
      <label for="exampleInputEmail1">Ad code</label>
      <textarea name="adcode" id="" cols="30" rows="10" class="form-control">{{$editad->adcode}}</textarea>
    </div>


  <br>



            <div class="form-group">
                <div class="custom-control custom-switch">
                <input type="checkbox" class="custom-control-input" id="customSwitchh" value="1" name="topheader1"
                <?php
          if($editad->topheader1 == 1){
            echo"checked";
          }
          ?>
                >
                <label class="custom-control-label" for="customSwitchh">Top Header 1</label>
                </div>
            </div>
            <div class="form-group">
                <div class="custom-control custom-switch">
                <input type="checkbox" class="custom-control-input" id="customSwitchh2" value="1" name="topheader2" <?php
                if($editad->topheader2 == 1){
                  echo"checked";
                }
                ?>>
                <label class="custom-control-label" for="customSwitchh2">Top Header 2</label>
                </div>
            </div>
            <div class="form-group">
                <div class="custom-control custom-switch">
                <input type="checkbox" class="custom-control-input" id="customSwitchh3" value="1" name="headsidead1" <?php
                if($editad->headsidead1 == 1){
                  echo"checked";
                }
                ?>>
                <label class="custom-control-label" for="customSwitchh3">Heading side ad 1</label>
                </div>
            </div>
            <div class="form-group">
                <div class="custom-control custom-switch">
                <input type="checkbox" class="custom-control-input" id="customSwitchh4" value="1" name="headsidead2" <?php
                if($editad->headsidead2 == 1){
                  echo"checked";
                }
                ?>>
                <label class="custom-control-label" for="customSwitchh4">Heading side ad 2</label>
                </div>
            </div>
            <div class="form-group">
                <div class="custom-control custom-switch">
                <input type="checkbox" class="custom-control-input" id="customSwitchh5" value="1" name="headsidead3" <?php
                if($editad->headsidead3 == 1){
                  echo"checked";
                }
                ?>>
                <label class="custom-control-label" for="customSwitchh5">Heading side ad 3</label>
                </div>
            </div>
            <div class="form-group">
                <div class="custom-control custom-switch">
                  <input type="checkbox" class="custom-control-input" id="customSwitchh45" value="1" name="tirtoad1" <?php
                  if($editad->tirtoad1 == 1){
                    echo"checked";
                  }
                  ?>>
                  <label class="custom-control-label" for="customSwitchh45">Tirto Vroman ad 1</label>
                </div>
              </div>
              <div class="form-group">
                <div class="custom-control custom-switch">
                  <input type="checkbox" class="custom-control-input" id="customSwitchh46" value="1" name="tirtoad2" <?php
                  if($editad->tirtoad2 == 1){
                    echo"checked";
                  }
                  ?>>
                  <label class="custom-control-label" for="customSwitchh46">Tirto Vroman ad 2</label>
                </div>
              </div>

            <div class="form-group">
                <div class="custom-control custom-switch">
                <input type="checkbox" class="custom-control-input" id="customSwitchh6" value="1" name="singlepagead" <?php
                if($editad->singlepagead == 1){
                  echo"checked";
                }
                ?>>
                <label class="custom-control-label" for="customSwitchh6">Single Pagead ad</label>
                </div>
            </div>

            <div class="form-group">
                <div class="custom-control custom-switch">
                <input type="checkbox" class="custom-control-input" id="customSwitchh7" value="1" name="catarcivead" <?php
                if($editad->catarcivead == 1){
                  echo"checked";
                }
                ?>>
                <label class="custom-control-label" for="customSwitchh7">Category & subcategory archive Pagead ad</label>
                </div>
            </div>

    <button type="submit" class="btn btn-primary">Submit</button>
  </form>
    <br>   
    <br>   
    <br>   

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