@extends('layouts.guest')
@section('webcontent')

@php
    $privacy_policy=DB::table('privacy_policy')->first();
@endphp

<br>
<br>
<div class="container">
    <div class="row">
    <div class="col-lg-12 col-sm-12 rowresize" style="flex:0 0 74%;max-width:74%;">
        <h1>{{$privacy_policy->heading}}</h1>
        {!!$privacy_policy->content!!}
    </div>
    </div>
    </div>

    <br>
    <br>
@endsection