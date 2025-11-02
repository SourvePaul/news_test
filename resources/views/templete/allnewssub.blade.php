@extends('layouts.guest')
@section('webcontent')
@php
    $ad = DB::table('ad')->get();
    $header=DB::table('header')->first();
@endphp

<div class="container">
    <div class="row">
    <div class="col-lg-9 col-sm-12 rowresize" style="flex:0 0 74%;max-width:74%;">

    <section>
    <div class="DCategoryTopNews2Mobile">
    <div class="row">

    {{-- @foreach ($subposts as $subpostsv)
    @php
        $slug=preg_replace('/\s+/u', '-', trim($subpostsv->title));
    @endphp

    
    <div class="col-lg-3 col-sm-6 d-flex">
    <div class="DCategoryTopNews2 align-self-stretch">
    <a href="{{ URL::to('view-post/'.$subpostsv->id.'/'.$slug) }}">
    
    <div class="Desc">
    <p class="pHead">{{$subpostsv->title}}</p>

    </div>
    </a>
    </div>
    </div>

    @endforeach---}}

@forelse ($subposts as $subpostsv)
@php
    $slug = preg_replace('/\s+/u', '-', trim($subpostsv->title));
@endphp
<div class="col-lg-3 col-sm-6 d-flex">
    <div class="DCategoryTopNews2 align-self-stretch">
        <a href="{{ URL::to('view-post/'.$subpostsv->id.'/'.$slug) }}">
            <div class="Imgresize">
                <figure class="ImgViewer">
                    <picture class="FixingRatio">
                        <img src="{{ asset($subpostsv->thumbnail) }}" alt="{{ $subpostsv->title }}" title="{{ $subpostsv->title }}" class="img-fluid img100 ImgRatio">
                    </picture>
                </figure>
            </div>
            <div class="Desc">
                <p class="pHead">{{ $subpostsv->title }}</p>
            </div>
        </a>
    </div>
</div>
@empty
<div class="col-12 text-center my-5">
    <div class="alert alert-info">
        <p class="text-center text-muted">No posts are available right now — please check back later.</p>
    </div>
</div>
@endforelse



  

    </div>
    </div>
    </section>  <br>  <br>  <br>
    <div class="row">
      
        {{$subposts->links()}}
    </div>

    </div>
    <div class="col-lg-3 col-sm-12 rowresize" style="flex: 0 0 26%;max-width: 26%;">
        @foreach ($ad as $adv)
        @if ($adv->catarcivead == 1)
            <br>
            {!!$adv->adcode!!}
        @else
            
        @endif
            
        @endforeach
    <div class="row mt-4"><div class="col-sm-12">
        {{-- {!!$header->fbembed!!} --}}
        @if($header && $header->fbembed)
        {!! $header->fbembed !!}
        @endif


    </div></div>
    <section class="DLPSTab2">
    <div class="panel panel-default">
    <div class="panel-heading">
    <ul class="nav nav-tabs" role="tablist">
    <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#tabs-1" role="tab">সর্বশেষ</a></li>
    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tabs-2" role="tab">জনপ্রিয়</a></li>
    </ul>
    </div>
    <div class="panel-body PanelHeight PanelHeightInner">
        @php
        // $latestnews=DB::table('post')->limit(14)->get()->orderBy('id','DESC');
        $latestnews = DB::table('post')->orderBy('id', 'DESC')->limit(14)->get();
    @endphp
    <div class="tab-content">
    <div class="tab-pane active" id="tabs-1" role="tabpanel">
    <ul class="LatestNewsList">
    @foreach ($latestnews as $latestnewsv)
    @php
        $slug=preg_replace('/\s+/u', '-', trim($latestnewsv->title));
    @endphp
        <li><a href="{{ URL::to('view-post/'.$latestnewsv->id.'/'.$slug) }}"><p>{{$latestnewsv->title}}</p></a></li>
    @endforeach

    </ul>
    @php
        $popular=DB::table('post')->where('popular',1)->limit(14)->get();
    @endphp
    </div>
    <div class="tab-pane" id="tabs-2" role="tabpanel">
    <ul class="LatestNewsList">
        @foreach ($popular as $popularv) 
        @php
            $slug=preg_replace('/\s+/u', '-', trim($popularv->title));
        @endphp
            <li><a href="{{ URL::to('view-post/'.$popularv->id.'/'.$slug) }}"><p>{{$popularv->title}}</p></a></li>
        @endforeach
    </ul>
    </div>
    </div>
    </div>
    </div>
    
    </section>
   
    </div>
    </div>
    </div>


@endsection