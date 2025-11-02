@extends('layouts.app')

@section('dashcontent')
<div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Dashboard</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>

<div class="row">
 
@php
    $totalpost=DB::table('post')->get();
@endphp
    <!-- ./col -->
    <div class="col-lg-12 col-12">
      <!-- small card -->
      <div class="small-box bg-success">
        <div class="inner">
          <h3>{{count($totalpost)}}<sup style="font-size: 20px"></sup></h3>

          <p>Total Post</p>
        </div>
        <div class="icon">
          <i class="ion ion-stats-bars"></i>
        </div>
        <a href="#" class="small-box-footer">
         
        </a>
      </div>
    </div>
    <!-- ./col -->

    <!--clender-->
    <div class="col-12">
      <div style="text-align:center;padding:1em 0;"> <h2><a style="text-decoration:none;" href="https://www.zeitverschiebung.net/en/country/bd"><span style="color:gray;">Current local time in</span><br />Bangladesh</a></h2> <iframe src="https://www.zeitverschiebung.net/clock-widget-iframe-v2?language=en&size=&timezone=Asia%2FDhaka" width="100%" height="150" frameborder="0" seamless></iframe> </div>
    </div>
    <!--clender-->
  

  </div>
@endsection
