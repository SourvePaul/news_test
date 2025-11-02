@extends('layouts.guest')
@section('meta')
  <meta property="og:url" content="{{Request::fullUrl()}}" />
  <meta property="og:type" content="website" />
  <meta property="og:title" content="{{ $singledata->title }}" />
  <meta property="og:description" content="   " />
  <meta property="og:image" content="{{URL::to($singledata->watermark)}}" />
@endsection
@section('webcontent')
@php
    $ad = DB::table('ad')->get();
	$header=DB::table('header')->first();
  
@endphp
<main>
    <div class="container">
    <div class="DetailsPage">
    <div class="row">
    <div class="col-lg-2 col-sm-12 rowresize" style="flex:0 0 20%;max-width:20%;">
    <div class="AdditionalInfo MobileHide">
    <div class="row"><div class="col-sm-12 pDate">
    <p>প্রকাশের সময়: <br>{{$singledata->post_date}}  {{$singledata->post_time}}</p>
    <p><i class="fa fa-eye" aria-hidden="true"></i> {{$singledata->view}}</p>
    
    </div>
    </div>
    <div class="DescTitle">
    <span class="ColorBox"></span><h2>{{$singledata->author_name}}</h2>
    </div>
    </div>
    <div class="RelatedNewsSec MobileHide">
    </div>
    </div>
    <div class="col-lg-7 col-sm-12 rowresize atPrint100 border-right-inner border-left-inner" style="flex:0 0 54%;max-width:54%;">
    
    <div class="DDetailsTitle">
    <h1>{{$singledata->title}}</h1>
    </div>
    <div class="AdditionalInfo MobileMenuShow">
    <div class="row"><div class="col-sm-12 pDate">
    <p>প্রকাশের সময়: {{$singledata->post_date}}  {{$singledata->post_time}}</p>
    <p><i class="fa fa-eye" aria-hidden="true"></i> {{$singledata->view}}</p>
    
    </div>
    </div>
    <div class="DescTitle">
    <span class="ColorBox"></span><h2>{{$singledata->author_name}}</h2>
    </div>
    </div>
    
    <article class="DDetailsContent">
    <div class="row"><div class="col-sm-12" vtype="">
    <img src="{{asset($singledata->thumbnail)}}" alt="{{$singledata->title}}" title="{{$singledata->title}}" class="img-fluid img100 TopImg">
    <p class="DDetailsCaption"></p>
    </div></div>
    <div id="contentDetails">
    {!!$singledata->details!!}

</div>
    <div class="row hidden-print"><div class="col-sm-12">
    </div></div>
    <div class="RelatedNewsSecM MobileMenuShow" >
    </div>
    <div class="row"><div class="col-sm-12 hidden-print">
        <div class="sharethis-inline-share-buttons" data-href="{{Request::url()}}"></div>
    </div></div>
    <div class="CommentsSection">
    <div class="row DMarginT30">
    <div class="col-sm-12">
<div class="fb-comments" data-href="{{Request::url()}}" data-width="" data-numposts="5"></div>
    </div>
    </div>
    </div>
    </article>
    <div class="row">
    <div class="col-sm-12">
    <div class="DReadMore hidden-print">
   
    <div class="row">

 @php
     $catd=DB::table('post')->where('post.cat_id', $singledata->cat_id)->limit(6)->get();
 @endphp
 @foreach ($catd as $item)
@php
    $slug=preg_replace('/\s+/u', '-', trim($item->title));
@endphp
    <div class="col-lg-4 col-md-6 col-sm-6 d-flex">
    <div class="DReadMoreList align-self-stretch">
    <a href="{{ URL::to('view-post/'.$item->id.'/'.$slug) }}">
    <div class="Imgresize">
    <figure class="ImgViewer">
    <picture class="FixingRatio">
    <img src="{{asset($item->thumbnail)}}" alt="{{$item->title}}" title="{{$item->title}}" class="img-fluid img100 ImgRatio"></picture>
    </figure>
    </div>
    <p>{{$item->title}}</p>
    </a>
    </div>
    </div>
    @endforeach
  
    </div>
    </div>
    </div>
    </div>
    </div>
    <div class="col-lg-3 col-md-12 col-sm-12 hidden-print rowresize" style="flex:0 0 26%;max-width:26%;">
    @foreach ($ad as $adv)
    @if ($adv->singlepagead == 1)
        {!!$adv->adcode!!}
    @else
        
    @endif
        
    @endforeach
 
    <div class="row mt-4"><div class="col-sm-12">
        {!!$header->fbembed!!}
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
    <div class="tab-content">
    <div class="tab-pane active" id="tabs-1" role="tabpanel">
        @php
        $latestnews=DB::table('post')->limit(14)->orderBy('id','DESC')->get();
    @endphp
    <ul class="LatestNewsList">
        @foreach ($latestnews as $latestnewsv)  
        @php
            $slug=preg_replace('/\s+/u', '-', trim($latestnewsv->title));
        @endphp
        <li><a href="{{ URL::to('view-post/'.$latestnewsv->id.'/'.$slug) }}"><p>{{$latestnewsv->title}}</p></a></li>
        @endforeach

      </ul>
    </div>
    @php
    $popular=DB::table('post')->where('popular',1)->limit(14)->orderBy('id','DESC')->get();
@endphp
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
    </div>
    </main>
    
@endsection