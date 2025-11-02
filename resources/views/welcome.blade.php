@extends('layouts.guest')
@section('webcontent')
@php
	$header=DB::table('header')->first();
    $ad = DB::table('ad')->get();
@endphp
<main>
    <div class="container">
    <div class="row">
	<div class="col-sm-9 rowresize" style="flex:0 0 74%;max-width:74.0%;">
    <div class="DLeadSec"><div class="row">

    <div class="col-lg-8 col-sm-12 rowresize" style="flex: 0 0 62%;max-width: 62.0%;">
    
    <div class="Lead-News">
        @php
            $headnews= DB::table('post')->where('headline',1)->where('publish',2)->orderBy('id','DESC')->first();
            $slug=preg_replace('/\s+/u', '-', trim($headnews->title));
        @endphp
    <a href="{{ URL::to('view-post/'.$headnews->id.'/'.$slug) }}">
    <div class="Imgresize"><figure class="ImgViewer"><picture class="FixingRatio"><img data-src="{{asset($headnews->thumbnail)}}" src="{{asset($headnews->thumbnail)}}" alt="{{$headnews->title}}" title="{{$headnews->title}}" class="img-fluid img100 Ratio Ratio16x9 ImgRatio"></picture></figure></div>
    <div class="Desc">
    <h1 class="Title">{{$headnews->title}}</h1>
    <div class="Brief" style="   overflow: hidden;
   text-overflow: ellipsis;
   display: -webkit-box;
   -webkit-line-clamp: 2; 
           line-clamp: 2; 
   -webkit-box-orient: vertical;"><p>{!!Str::limit($headnews->excerpt, 100)!!}</div>
    </div>
    </a>

    </div>
    </div>

    <div class="col-lg-4 col-sm-12 rowresize" style="flex: 0 0 38%;max-width: 38.0%;">
    <div class="DTop2">
        @php
            $headnewsside= DB::table('post')->where('headline',1)->where('publish',2)->limit(5)->skip(1)->orderBy('id','DESC')->get();
            
        @endphp
    @foreach ($headnewsside as $headnewssidev)
    @php
        $slug=preg_replace('/\s+/u', '-', trim($headnewssidev->title));
    @endphp
    <div class="DLeadNewsList">
    <a href="{{ URL::to('view-post/'.$headnewssidev->id.'/'.$slug) }}">
    <div class="Desc"><h3 class="Title">{{$headnewssidev->title}}</h3></div>
    </a>
    </div>
  @endforeach
    </div> <div class="DAdd text-center">
    <a href="#"><img src="media/PhotoGallery/2021October/dinmohammed-2111011306-2111231247.png" alt="" title="" class="img-fluid"></a> </div>
    </div>
    </div></div>
    <div class="DSpeOneSec"><div class="row">

    @php
            $headnewsfooter= DB::table('post')->where('headline',1)->limit(6)->skip(5)->orderBy('id','DESC')->get();
    @endphp
    @foreach ($headnewsfooter as $headnewsfooterv)
    @php
    $slug=preg_replace('/\s+/u', '-', trim($headnewsfooterv->title));
    @endphp 
	<div class="col-lg-4 col-sm-12 d-flex border-right-inner">
    <div class="DSpecialTop2 align-self-stretch">
    <a href="{{URL::to('view-post/'.$headnewsfooterv->id.'/'.$slug) }}">
    <div class="row">
    <div class="col-sm-5">
    <div class="Imgresize">
    <figure class="ImgViewer">
    <picture class="FixingRatio">
    <img data-src="{{asset($headnewsfooterv->thumbnail)}}" src="http://localhost/tathagata.online//public/image/loadimage.jpg" alt="{{$headnewsfooterv->title}}" title="{{$headnewsfooterv->title}}" class="img-fluid img100 Ratio Ratio16x9 ImgRatio">
    </picture>
    </figure>
    </div>
    </div>
    <div class="col-sm-7">
    <div class="Desc">
    <h3 class="Title">{{$headnewsfooterv->title}}</h3>
    </div>
    </div>
    </div>
    </a>
    </div>
    </div>
    @endforeach
	

	
	</div></div>
	

  
    </div>
    <div class="col-sm-3 rowresize" style="flex:0 0 26%;max-width:26.0%;">


    <section>
 <div class="LatestVideo">
<div class="LatestVideoTop">
<div id="carouselExampleControls" class="carousel slide pointer-event" data-ride="carousel">
<div class="carousel-inner">
    @php
            $videogal= DB::table('post')->where('video_gallery',1)->limit(1)->orderBy('id','DESC')->get();
    @endphp

@foreach($videogal as $videogalv)
    @php
        $videoslug=preg_replace('/\s+/u', '-', trim($videogalv->title));
    @endphp 
<div class="carousel-item active carousel-item-left">
<a href="{{ URL::to('view-video/'.$videogalv->id.'/'.$videoslug) }}">
<div class="Imgresize"><figure class="ImgViewer"><picture class="FixingRatio">
<img class="img-fluid img100 ImgRatio d-block w-100" data-aspectratio="" data-src="{{$videogalv->thumbnail}}" src="{{$videogalv->thumbnail}}" alt="{{$videogalv->title}}" title="{{$videogalv->title}}">
</picture></figure>
</div>
<h4 class="Title">{{$videogalv->title}}</h4>
</a>
</div>	
@endforeach
	

@php
     $videogalsp= DB::table('post')->where('video_gallery',1)->limit(8)->skip(1)->orderBy('id','DESC')->get();
@endphp

@foreach($videogalsp as $videogalspv)	
    @php
        $videoslug=preg_replace('/\s+/u', '-', trim($videogalspv->title));
    @endphp
<div class="carousel-item carousel-item-next carousel-item-left">
<a href="{{ URL::to('view-video/'.$videogalspv->id.'/'.$videoslug) }}">
<div class="Imgresize"><figure class="ImgViewer"><picture class="FixingRatio">
<img class="img-fluid img100 ImgRatio d-block w-100" data-aspectratio="" data-src="{{$videogalspv->thumbnail}}" src="{{$videogalspv->thumbnail}}" alt="{{$videogalspv->title}}" title="{{$videogalspv->title}}">
</picture></figure>
</div>
<h4 class="Title">{{$videogalspv->title}}</h4>
</a>
</div>
@endforeach




</div>
<a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
<span class="carousel-control-prev-icon" aria-hidden="true"></span>
<span class="sr-only">Previous</span>
</a>
<a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
<span class="carousel-control-next-icon" aria-hidden="true"></span>
<span class="sr-only">Next</span>
</a>
</div>
</div>
</div>
    <div><h2></h2></div>
     @foreach ($ad as $adv)
        @if ($adv->headsidead1 == 1)  
        {!!$adv->adcode!!}  
 
    @else
            
    @endif
        
    @endforeach
    </section>
 
    
    </div>
	
    </div>
    <div class="row">
    <div class="col-sm-9 rowresize" style="flex:0 0 74%;max-width:74.0%;">
    <div class="DCategoryHeading"><a> <span>|</span> সংবাদ </a></div>
    <div class="DCatType1">
    @php
            $silposang= DB::table('post')->where('cat_id',34)->limit(1)->orderBy('id','DESC')->first();
            $slug=preg_replace('/\s+/u', '-', trim($silposang->title));
    @endphp
	<div class="DCatType1LeadNews">
    <a href="{{ URL::to('view-post/'.$silposang->id.'/'.$slug) }}">
    <div class="row">
    <div class="col-sm-7">
    <div class="Imgresize"><figure class="ImgViewer">
        <picture class="FixingRatio"><img data-src="{{$silposang->thumbnail}}" src="{{asset('http://localhost/tathagata.online//public/image/loadimage.jpg')}}" alt="{{$silposang->title}}" title="{{$silposang->title}}" class="img-fluid img100 Ratio Ratio16x9 ImgRatio"></picture></figure></div></div>
    <div class="col-sm-5">
    <div class="Desc">
    <h3 class="Title">{{$silposang->title}}</h3>
    <div class="Brief" style="   overflow: hidden;
   text-overflow: ellipsis;
   display: -webkit-box;
   -webkit-line-clamp: 2; 
           line-clamp: 2; 
   -webkit-box-orient: vertical;"><p>{!!Str::limit($silposang->excerpt, 150)!!}</p></div>
    </div></div>
    </div>
    </a>
    </div>
	
    <div class="row">
	
	
	@php
            $silposangfooter= DB::table('post')->where('cat_id',34)->limit(3)->skip(1)->orderBy('id','DESC')->get();
            
			
    @endphp
    
    @foreach ($silposangfooter as $silposangfooterv)
    @php
        $slug=preg_replace('/\s+/u', '-', trim($silposangfooterv->title));
    @endphp
	<div class="col-sm-4 d-flex">
    <div class="DCatType1NewsList align-self-stretch">
    <a href="{{ URL::to('view-post/'.$silposangfooterv->id.'/'.$slug) }}">
    <div class="Desc">
    <h3 class="Title">{{$silposangfooterv->title}}</h3>
    <div class="Brief" style="overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2;line-clamp: 2; -webkit-box-orient: vertical;">
	{!!$silposangfooterv->excerpt!!}
	</div>
    </div>
    </a>
    </div>
	</div>
	@endforeach
	
	
	</div></div>
    </div>
    <div class="col-sm-3 rowresize" style="flex:0 0 26%;max-width:26.0%;">
    @foreach ($ad as $adv)
        @if ($adv->headsidead2 == 1)
            {!!$adv->adcode!!}
        @else
            
        @endif
    @endforeach 
    

    <section class="DLPSTab2 mt-3">
    <div class="panel panel-default">
    <div class="panel-heading">
    <ul class="nav nav-tabs" role="tablist">
    <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#tabs-1" role="tab">সর্বশেষ</a></li>
    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tabs-2" role="tab">জনপ্রিয়</a></li>
    </ul>
    </div>
	
    <div class="panel-body PanelHeight">
    <div class="tab-content">
    <div class="tab-pane active" id="tabs-1" role="tabpanel">
    <ul class="LatestNewsList">
	@php
        $latestnews=DB::table('post')->limit(14)->orderBy('id','DESC')->get();
    @endphp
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
                <li><a href="{{ URL::to('view-post/'.$popularv->id.'/'.$slug) }}"><p>{{$popularv->title}}</p></a>
            @endforeach
    
        </ul>
    </div>
    </div>
    </div>
	
	
    </div>
    <div class="allnews"><a href="{{URL('/all')}}">সকল খবর <i class="fa fa-angle-double-right"></i></a></div>
    </section>
    </div>
    </div>
    <div class="row">
    <div class="col-sm-9">
    <div class="DCategoryHeading"><a><span>|</span> বাণিজ্য </a></div>
    <div class="DCatTypeMetropolis">
    <div class="row">
	@php
        $tripitok=DB::table('post')->where('cat_id',36)->limit(1)->orderBy('id','DESC')->first();
        $slug=preg_replace('/\s+/u', '-', trim($tripitok->title));
        
    @endphp
	<div class="col-lg-6 col-sm-12 d-flex">
    <div class="DMetropolisLeadNews align-self-stretch">
    <a href="{{ URL::to('view-post/'.$tripitok->id.'/'.$slug) }}">
    <div class="Imgresize"><figure class="ImgViewer"><picture class="FixingRatio"><img data-src="{{asset($tripitok->thumbnail)}}" src="{{asset($tripitok->thumbnail)}}" alt="{{$tripitok->title}}" title="{{$tripitok->title}}" class="img-fluid img100 Ratio Ratio16x9 ImgRatio"></picture></figure></div>
    <div class="Desc">
    <h3 class="Title">{{$tripitok->title}}</h3>
    <div class="Brief" style="overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2;line-clamp: 2; -webkit-box-orient: vertical;">{!!$tripitok->excerpt!!}</div>
    </div>
    </a>
    </div>
    </div>
	
    <div class="col-lg-6 col-sm-12">
    <div class="DCatType3Top2">
	
	
     @php
        $tripitokside=DB::table('post')->where('cat_id',36)->limit(3)->skip(1)->orderBy('id','DESC')->get();
    @endphp	
	@foreach ($tripitokside as $tripitoksidev)
        @php
            $slug=preg_replace('/\s+/u', '-', trim($tripitoksidev->title));
        @endphp
    
	<div class="DMetropolisNList">
    <a href="{{ URL::to('view-post/'.$tripitoksidev->id.'/'.$slug) }}">
    <div class="row">
    <div class="col-lg-5 col-sm-3">
    <div class="Imgresize">
    <figure class="ImgViewer">
    <picture class="FixingRatio"><img data-src="{{asset($tripitoksidev->thumbnail)}}" src="http://localhost/tathagata.online//public/image/loadimage.jpg" alt="{{$tripitoksidev->title}}" title="{{$tripitoksidev->title}}" class="img-fluid img100 Ratio Ratio16x9 ImgRatio">
    </picture>
    </figure>
    </div>
    </div>
    <div class="col-lg-7 col-sm-9">
    <div class="Desc">
    <h3 class="Title">{{$tripitoksidev->title}}</h3>
    <div class="Brief" style="overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2;line-clamp: 2; -webkit-box-orient: vertical;"><p>{!!$tripitoksidev->excerpt!!}</p></div>
    </div>
    </div>
    </div>
    </a>
    </div>
	
	@endforeach
	
	
	</div></div></div>
    </div>
    </div>
    <div class="col-sm-3">
    <div class="row"><div class="col-sm-12"><div class="DFbPage">
        {!!$header->fbembed!!}
    </div></div></div>
    @foreach ($ad as $adv)
    @if ($adv->headsidead3 == 1)
        {!!$adv->adcode!!}
    @else
        
    @endif
@endforeach 
 
   

    </div>
    </div>
    </div>
    <div class="DTreadSec">
    <div class="container">
    <div class="row">
    <div class="col-lg-12 col-sm-12">
    <div class="DCategoryHeading"><a><span>|</span> খেলা</a></div>
    <div class="DCatType2">
    <div class="row">
	@php
        $purakitti=DB::table('post')->where('cat_id',38)->limit(4)->orderBy('id','DESC')->get(); 
    @endphp

    @foreach ($purakitti as $purakittiv)
        
   @php
       $slug=preg_replace('/\s+/u', '-', trim($purakittiv->title));
   @endphp
	<div class="col-lg-3 col-sm-6 d-flex">
    <div class="DTreadNList align-self-stretch">
    <a href="{{ URL::to('view-post/'.$purakittiv->id.'/'.$slug) }}">
    <div class="Imgresize"><figure class="ImgViewer"><picture class="FixingRatio"><img data-src="{{asset($purakittiv->thumbnail)}}" src="http://localhost/tathagata.online//public/image/loadimage.jpg" alt="{{$purakittiv->title}}" title="{{$purakittiv->title}}" class="img-fluid img100 Ratio Ratio16x9 ImgRatio"></picture></figure></div>
    <div class="Desc"><h3 class="Title">{{$purakittiv->title}}</h3></div>
    </a>
    </div>
    </div>
    @endforeach
	
	
	</div>
    </div>
    </div>
    </div>
    </div>
    </div>
    <div class="DF0F0F0BG">
    <div class="container">
    <div class="row">
@foreach ($ad as $adv)
@if ($adv->tirtoad1 == 1)
        {!!$adv->adcode!!}
@else
    
@endif
  
 @endforeach
@foreach ($ad as $adv)
@if ($adv->tirtoad2 == 1)
        {!!$adv->adcode!!}
@else
    
@endif
  
 @endforeach


    </div>
    </div>
    </div>
    <div class="container">
    <div class="row">
    <div class="col-lg-12 col-sm-12">
    <div class="DCategoryHeading"><a><span>|</span> বিনোদন</a></div>
    <div class="DCatType3">
    <div class="row">
	@php
        $tirtovromon = DB::table('post')->where('cat_id',39)->limit(1)->orderBy('id','DESC')->first();
        $slug=preg_replace('/\s+/u', '-', trim($tirtovromon->title)); 
    @endphp
	<div class="col-lg-6 col-sm-12 d-flex border-right-inner">
    <div class="DSportsLeadNews align-self-stretch">
    <a href="{{ URL::to('view-post/'.$tirtovromon->id.'/'.$slug) }}">
    <div class="Imgresize"><figure class="ImgViewer"><picture class="FixingRatio"><img data-src="{{asset($tirtovromon->thumbnail)}}" src="http://localhost/tathagata.online//public/image/loadimage.jpg" alt="{{$tirtovromon->title}}" title="{{$tirtovromon->title}}" class="img-fluid img100 Ratio Ratio16x9 ImgRatio"></picture></figure></div>
    <div class="Desc">
    <h3 class="Title">{{$tirtovromon->title}}</h3>
    <div class="Brief" style="overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2;line-clamp: 2; -webkit-box-orient: vertical;"><p>{!!Str::limit($tirtovromon->excerpt, 150)!!}</p></div>
    </div>
    </a>
    </div>
    </div>
	
    <div class="col-lg-6 col-sm-12">
    <div class="DCatType3Top2">
	@php
        $tirtovromonfooter = DB::table('post')->where('cat_id',39)->limit(3)->skip(1)->orderBy('id','DESC')->get(); 
    @endphp
    @foreach ($tirtovromonfooter as $tirtovromonfooterv)
    @php
        $slug=preg_replace('/\s+/u', '-', trim($tirtovromonfooterv->title));
    @endphp
	<div class="DSportsNList">
    <a href="{{ URL::to('view-post/'.$tirtovromonfooterv->id.'/'.$slug) }}">
    <div class="row">
    <div class="col-lg-5 col-sm-3">
    <div class="Imgresize">
    <figure class="ImgViewer">
    <picture class="FixingRatio"><img data-src="{{asset($tirtovromonfooterv->thumbnail)}}" src="{{asset($tirtovromonfooterv->thumbnail)}}" src="http://localhost/tathagata.online//public/image/loadimage.jpg" title="{{$tirtovromonfooterv->title}}" class="img-fluid img100 Ratio Ratio16x9 ImgRatio">
    </picture>
    </figure>
    </div>
    </div>
    <div class="col-lg-7 col-sm-9">
    <div class="Desc">
    <h3 class="Title">{{$tirtovromonfooterv->title}}</h3>
    <div class="Brief" style="overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2;line-clamp: 2; -webkit-box-orient: vertical;"><p>{!!$tirtovromonfooterv->excerpt!!}</p></div>
    </div>
    </div>
    </div>
    </a>
    </div>
    @endforeach
	</div></div>
	
	</div>
    </div>
    </div>
    </div>
    </div>
    <div class="container">
    <div class="row">
    <div class="col-lg-12 col-sm-12">
    <div class="DCategoryHeading"><a><span>|</span> আন্তর্জাতিক</a></div>
    <div class="DCatType4">
    <div class="row">

	@php
        $soroniyoboroniyo= DB::table('post')->where('cat_id',43)->limit(2)->orderBy('id','DESC')->get();
    @endphp
    @foreach ($soroniyoboroniyo as $soroniyoboroniyov)
    @php
        $slug=preg_replace('/\s+/u', '-', trim($soroniyoboroniyov->title));
    @endphp
	<div class="col-lg-6 col-sm-12 d-flex border-right-inner">
    <div class="DEntTopNews align-self-stretch">
    <a href="{{ URL::to('view-post/'.$soroniyoboroniyov->id.'/'.$slug) }}">
    <div class="Imgresize">
    <figure class="ImgViewer"><picture class="FixingRatio"><img data-src="{{asset($soroniyoboroniyov->thumbnail)}}" src="http://localhost/tathagata.online//public/image/loadimage.jpg" alt="{{$soroniyoboroniyov->title}}" title="{{$soroniyoboroniyov->title}}" class="img-fluid img100 Ratio Ratio16x9 ImgRatio"></picture></figure>
    </div>
    <div class="Desc">
    <h3 class="Title">{{$soroniyoboroniyov->title}}</h3>
    </div>
    </a>
    </div>
    </div>
	@endforeach
	
	@php
        $soroniyoboroniyofooter= DB::table('post')->where('cat_id',43)->limit(4)->skip(2)->orderBy('id','DESC')->get();
    @endphp	
    @foreach ($soroniyoboroniyofooter as $soroniyoboroniyofooterv)
    @php
        
        $slug=preg_replace('/\s+/u', '-', trim($soroniyoboroniyofooterv->title));
    @endphp
	<div class="col-lg-3 col-sm-6 d-flex">
    <div class="DEntNewsList align-self-stretch">
    <a href="{{ URL::to('view-post/'.$soroniyoboroniyofooterv->id.'/'.$slug) }}">
    <div class="Imgresize">
    <figure class="ImgViewer"><picture class="FixingRatio"><img data-src="{{asset($soroniyoboroniyofooterv->thumbnail)}}" src="http://localhost/tathagata.online//public/image/loadimage.jpg" alt="{{$soroniyoboroniyofooterv->title}}" title="{{$soroniyoboroniyofooterv->title}}" class="img-fluid img100 Ratio Ratio16x9 ImgRatio"></picture></figure>
    </div>
    <div class="Desc">
    <h3 class="Title">{{$soroniyoboroniyofooterv->title}}</h3>
    <div class="Brief" style="overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2;line-clamp: 2; -webkit-box-orient: vertical;"><p>{!!$soroniyoboroniyofooterv->excerpt!!}</p></div>
    </div>
    </a>
    </div>
    </div>
	@endforeach




	</div>
    </div>
    </div>
    </div>
    <div class="DBorder2"></div>
    <div class="row">
    <div class="col-lg-12 col-sm-12">
    <div class="DCategoryHeading"><a><span>|</span> রাজনীতি</a></div>
    <div class="DCatType3">
    <div class="row">
	@php
        $sfollogata=DB::table('post')->where('cat_id',44)->limit(1)->orderBy('id','DESC')->first();
        $slug=preg_replace('/\s+/u', '-', trim($sfollogata->title));
    @endphp
	<div class="col-lg-6 col-sm-12 d-flex border-right-inner">
    <div class="DSportsLeadNews align-self-stretch">
    <a href="{{ URL::to('view-post/'.$sfollogata->id.'/'.$slug) }}">
    <div class="Imgresize"><figure class="ImgViewer"><picture class="FixingRatio"><img data-src="{{asset($sfollogata->thumbnail)}}" src="http://localhost/tathagata.online//public/image/loadimage.jpg" alt="{{$sfollogata->title}}" title="{{$sfollogata->title}}" class="img-fluid img100 Ratio Ratio16x9 ImgRatio"></picture></figure></div>
    <div class="Desc">
    <h3 class="Title">{{$sfollogata->title}}</h3>
    <div class="Brief" style="overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2;line-clamp: 2; -webkit-box-orient: vertical;"><p>{!!$sfollogata->excerpt!!}</p></div>
    </div>
    </a>
    </div>
    </div>
	
    <div class="col-lg-6 col-sm-12">
    <div class="DCatType3Top2">
    @php
        $sfollogatafooter=DB::table('post')->where('cat_id',44)->limit(3)->skip(1)->orderBy('id','DESC')->get();
    @endphp
    @foreach ($sfollogatafooter as $sfollogatafooterv)
    @php
        $slug=preg_replace('/\s+/u', '-', trim($sfollogatafooterv->title));
    @endphp
	<div class="DSportsNList">
    <a href="{{ URL::to('view-post/'.$sfollogatafooterv->id.'/'.$slug) }}">
    <div class="row">
    <div class="col-lg-5 col-sm-3">
    <div class="Imgresize">
    <figure class="ImgViewer">
    <picture class="FixingRatio"><img data-src="{{asset($sfollogatafooterv->thumbnail)}}" src="http://localhost/tathagata.online//public/image/loadimage.jpg" alt="{{$sfollogatafooterv->title}}" title="{{$sfollogatafooterv->title}}" class="img-fluid img100 Ratio Ratio16x9 ImgRatio">
    </picture>
    </figure>
    </div>
    </div>
    <div class="col-lg-7 col-sm-9">
    <div class="Desc">
    <h3 class="Title">{{$sfollogatafooterv->title}}</h3>
    <div class="Brief" style="overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2;line-clamp: 2; -webkit-box-orient: vertical;"><p>{!!Str::limit($sfollogatafooterv->excerpt, 120)!!}</p></div>
    </div>
    </div>
    </div>
    </a>
    </div>
	@endforeach

	
	</div></div></div>
    </div>
    </div>
    </div>
    </div>
    <div class="DTreadSec">
    <div class="container">
    <div class="row">
    <div class="col-lg-12 col-sm-12">
    <div class="DCategoryHeading"><a><span>|</span> রাজধানী</a></div>
    <div class="DCatType8">
	<div class="row">

    @php
        $muktokotha=DB::table('post')->where('cat_id',45)->limit(4)->orderBy('id','DESC')->get();
    @endphp
    @foreach ($muktokotha as $muktokothav)
    @php
        $slug=preg_replace('/\s+/u', '-', trim($muktokothav->title));
    @endphp
	<div class="col-lg-3 col-sm-6 d-flex">
    <div class="DArtLiNList align-self-stretch">
    <a href="{{ URL::to('view-post/'.$muktokothav->id.'/'.$slug) }}">
    <div class="Imgresize"><figure class="ImgViewer"><picture class="FixingRatio"><img data-src="{{asset($muktokothav->thumbnail)}}" src="http://localhost/tathagata.online//public/image/loadimage.jpg" alt="{{$muktokothav->title}}" title="{{$muktokothav->title}}" class="img-fluid img100 Ratio Ratio16x9 ImgRatio"></picture></figure></div>
    <div class="Desc"><h3 class="Title">{{$muktokothav->title}}</h3></div>
    </a>
    </div>
    </div>
	@endforeach

	

	
	</div></div>
    </div>
    </div>
    </div>
    </div>
 

    </main>


@endsection