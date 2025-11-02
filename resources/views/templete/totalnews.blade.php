@extends('layouts.guest')
@section('webcontent')

<main data-check="<br />
<b>Notice</b>:  Undefined index: dtDate in <b>/home/admin/public_html/archives/index.php</b> on line <b>112</b><br />
">
<div class="container">
<div class="row">
<div class="col-sm-12 paddingLeft0 MarginTop10">
<div class="row read-more-container">

@foreach ($posts as $item) 
@php
    $slug=preg_replace('/\s+/u', '-', trim($item->title));
@endphp
<div class="col-lg-6 col-md-12 col-sm-12 countclass" data-content="1">
<div class="DCategoryListNews MarginTop20">
<div class="row">
<div class="col-sm-4">
<a href="{{ URL::to('view-post/'.$item->id.'/'.$slug) }}"><img src="{{asset($item->thumbnail)}}" alt="{{$item->title}}" title="{{$item->title}}" class="img-fluid img100"></a>

</div>
<div class="col-sm-8">
<a href="{{ URL::to('view-post/'.$item->id.'/'.$slug) }}"> <h3 class="pHead">{{$item->title}}</h3></a>
</div>
</div>

</div>
</div>
@endforeach






</div>
</div>
</div>
<br>
<br>
<br>

      
    {{$posts->links()}}

<br>
<br>
<br>
</div>
</main>

@endsection