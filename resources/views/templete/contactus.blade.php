@extends('layouts.guest')
@section('webcontent')

@php
    $contact_us=DB::table('contact_us')->first();
@endphp
<br>
<br>
<div class="container">
    <div class="row">
    <div class="col-lg-12 col-sm-12 rowresize" style="flex:0 0 74%;max-width:74%;">
        <h1>{{$contact_us->heading}}</h1>
        {!!$contact_us->content!!}
    </div>
    </div>
    </div>

    <br>
    <br>
@endsection