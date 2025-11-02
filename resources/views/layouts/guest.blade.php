@php
	$header=DB::table('header')->first();
	$datasite = DB::table('seo')->first();
	$ad = DB::table('ad')->get();
@endphp

<!doctype html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">
<title>{{$datasite->site_title}}</title>
<meta name="csrf-token" content="{{csrf_token()}}">
@yield('meta')
<meta name="description" content="{{$datasite->description}}">

<meta name="keywords" content="{{$datasite->keyword}}">
<link type="image/x-icon" rel="icon" href="{{$datasite->favicon}}">
<link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" type="text/css" href="{{asset('public/fontend/common/css/main.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('public/fontend/common/css/SolaimanLipi.css')}}">

<!-- Swiper CSS & JS (CDN) -->
<link rel="stylesheet" href="https://unpkg.com/swiper@11/swiper-bundle.min.css" />
<script src="https://unpkg.com/swiper@11/swiper-bundle.min.js"></script>

<script type="text/javascript" src="{{asset('public/fontend/js/jquery/2.2.4/jquery.min.js')}}"></script>
<script async src="https://cse.google.com/cse.js?cx=f381576c2a171a261"></script>
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8336649725439257"
     crossorigin="anonymous"></script>
<script type="text/javascript" src="https://platform-api.sharethis.com/js/sharethis.js#property=61e2f02bff128600190d0556&product=inline-share-buttons" async="async" data-href="{{Request::url()}}"></script>
<meta name="facebook-domain-verification" content="9r43z8q7hdl7k41ix5vnehxtrx57xi" />
</head>
<body>

<header>
	<style>
		html {
  scroll-behavior: smooth;
      -webkit-user-select: none;
        -webkit-touch-callout: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
}
/*.DHeaderTop.MobileHide {
    background: #fac7ba;
}
.DHeaderNav {
    background: #f15726;
}
div#navbarNav {
    background-color: #f15726;
}
.DHeaderNav .navbar-light .navbar-nav .nav-item .nav-link {
    color: black;
}
.Lead-News .Title {
    color: #f15726;
}
.DLPSTab2 .nav-tabs .nav-item a.active {
    background: #f15726;
}
.DLeadNewsList {
    background: #fac7ba;
}
.Lead-News .Desc {
    background: #fac7ba59;
}
.DCatType1LeadNews {
    background: #fac7ba;
}
.DLPSTab2 .nav-tabs .nav-item a {
    background: #fac7ba;
}
.LatestNewsList li {
    background: #ebdbdb;
}
.allnews a {
    background: #f15726;
}
.DTreadSec {
    background: #ebdbdb;
    
}
.DCategoryHeading a span {
    color: #f15726;
}
.DFooterTop {
    background: #e0c8c2;
}
.DFooterBottom {
    background: #000000;
}
.DFooterBottom p {
    color: #fff;
}
.back_to_top.on{
color: #f15726;
}
.DTreadNList {
    background: #fbe3e3;
}
.DMetropolisLeadNews {
    background: #fbe3e3;
}
.DReadMoreList {
  background: #fbe3e3;
}
.LatestVideoTop .Title {
  color: #000;
  background: #fac7ba;
}
.LatestVideo {
  border: 3px solid #f15726;
}
.DHeaderNav .navbar-light .navbar-nav .nav-item .nav-link:hover {
  box-shadow: 0 -3px 0px 0px #000 inset;
  background: #FAC7BA;
}
.dropdown-menu {
     background: #f15726;
}
.dropdown-item:focus, .dropdown-item:hover{
    background-color: #fac7ba;
}
.dropdown-item:focus, .dropdown-item:hover {
  color: black;
}
.sticky2{
    background: #fac7ba;
}
main{
    background: #ebdbdb;
}*/

<style>
    .sportsSlider .swiper-pagination {
        position: static;
        margin-top: 12px;
    }
    .sportsSlider .swiper-pagination-bullet {
        background: #ccc;
        opacity: 1;
    }
    .sportsSlider .swiper-pagination-bullet-active {
        background: #00A859;
    }
</style>

	</style>
<div class="DHeaderTop MobileHide">
<div class="container">
<div class="row">
<div class="col-lg-4 col-sm-6" id="go_up">
<div class="row h-100"><div class="col-sm-12 m-auto"><div class="DateTimeBn MobileHide">
	<?php 
$currentDate = date("l, F j, Y");
$engDATE = array('1','2','3','4','5','6','7','8','9','0','January','February','March','April',
'May','June','July','August','September','October','November','December','Saturday','Sunday',
'Monday','Tuesday','Wednesday','Thursday','Friday');
$bangDATE = array('১','২','৩','৪','৫','৬','৭','৮','৯','০','জানুয়ারী','ফেব্রুয়ারী','মার্চ','এপ্রিল','মে',
'জুন','জুলাই','আগস্ট','সেপ্টেম্বর','অক্টোবর','নভেম্বর','ডিসেম্বর','শনিবার','রবিবার','সোমবার','মঙ্গলবার','
বুধবার','বৃহস্পতিবার','শুক্রবার' 
);
$convertedDATE = str_replace($engDATE, $bangDATE, $currentDate);
echo "$convertedDATE || ";
?>
<?php 
date_default_timezone_set("Asia/Dhaka");
$currentdate = date('');
?>

<p class="date"><?php echo "$currentdate"; ?>  <span id="date-today"></span></p></div></div></div>
</div>
<div class="col-lg-4 col-sm-4 text-center">
<div class="navbar-header">
<a href="/" class="DLogo" rel="home">
<img src="{{asset($header->logo)}}" title="{{$datasite->site_title}}" alt="{{$datasite->site_title}}" class="img-fluid img100">
</a>
<!--Backend Developed  -->
</div>
</div>
<div class="col-lg-4 col-sm-4 text-right">
<div class="row h-100">
<div class="col-sm-12 m-auto">
<div class="HeaderTopSocial">
<div class="DSocialLink">
<ul>
<li><a href="{{$header->facebook}}" target="_blank"><i class="fa fa-facebook"></i></a></li>
<li><a href="{{$header->twitter}}" target="_blank"><i class="fa fa-twitter"></i></a></li>
<li><a href="{{$header->youtube}}" target="_blank"><i class="fa fa-youtube"></i></a></li>
<li><a href="{{$header->instagram}}" target="_blank"><i class="fa fa-instagram"></i></a></li>
</ul>
</div>
</div>
<div class="DHeaderSearch">



<form name="frmSearch" action="{{route('search') }}" target="_blank" method="get">
<div class="input-group">
<input type="text" name="search" id="search" class="form-control" placeholder="অনুসন্ধান..." required />
<div class="input-group-append">
<button class="btn btn-secondary" type="submit">
<i class="fa fa-search"></i>
</button>
</div>
</div>
</form>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
{{-- <div class="DHeaderAdd MobileHide">
<div class="container">
<div class="row">
	@foreach ($ad as $adv)
	@if ($adv->topheader1 == 1)
		{!!$adv->adcode!!}
	@else
		
	@endif
	@if ($adv->topheader2 == 1)
		{!!$adv->adcode!!}
	@else
		
	@endif
		
	@endforeach

</div>
</div>
</div> --}}
<div id="myHeader">
<div class="DHeaderNav MobileHide" style="background-color:rgba(156, 0, 1, 1);">
<div class="container">
<div class="row">
<div class="col-lg-12 col-sm-12">
<nav class="navbar navbar-expand-lg navbar-light bg-light">
<a href="/" class="woodmart-logo woodmart-sticky-logo" rel="home"><img src="{{asset($header->logo)}}" title="{{$datasite->site_title}}" alt="{{$datasite->site_title}}" class="img-fluid img100"></a>
<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
<span class="navbar-toggler-icon"></span>
</button>
<!--Backend Developed -->
<div class="collapse navbar-collapse" id="navbarNav" style="background: radial-gradient(circle, rgb(251 216 105) 0%, rgb(221 29 27) 50%, rgba(156, 0, 1, 1) 100%);">
<ul class="navbar-nav m-auto">
<li class="nav-item active"><a class="nav-link" href="/" style="font-size: 16px;font-weight: bold;"><i class="fa fa-home"></i> প্রচ্ছদ</a></li>
<!--menu Start-->
@php
	$menu=DB::table('menu')->orderBy('id','ASC')->get();
	$submenu=DB::table('submenu')->orderBy('id','ASC')->get();
@endphp
@foreach ($menu as $menuv)
@php
	$fropdown=DB::table('submenu')->where('menu_id',$menuv->id)->get();
@endphp
<li class="nav-item dropdown">
	<div class="dropdown">
	<a class="nav-link dropdown-toggle" href="{{URL::to('/posts/'.$menuv->id.'/'.$menuv->menuname)}}" id="dropdownMenuButton" role="button" data-toggle="dropdown disable" aria-haspopup="true" aria-expanded="false">
        {{$menuv->menuname}}  
        <?php
          if($menuv->subm == 1){
            echo '<i class="fa fa-angle-down"></i>';
          }
          ?> </a>
	<div class="dropdown-menu" aria-labelledby="navbarDropdown">
		@foreach ($fropdown as $fropdownv)
		<a class="dropdown-item" href="{{URL::to('/postss/'.$fropdownv->id.'/'.$fropdownv->submenuname)}}">{{$fropdownv->submenuname}}</a>
		@endforeach
	</div>
	</div>
</li>
@endforeach



<!--menu End-->

</ul>
</div>
</nav>
</div>
</div>
</div>
<div class="search_block Hide">
<div class="col-xl">
<form action="#" method="get">
<div class="search_logo display-flex">
<input type="text" name="title" placeholder="What You Would Like to Search">
<button><i class="fa fa-search"></i></button>
<a href="#" class="close-search"><i class="fa fa-times"></i></a>
</div>
</form>
</div>
</div>
</div>
<!--Backend Developed -->

<div class="container">
<div class="row">
<div class="col-sm-12">
<div class="clearfix"></div>
<div class="search-bar collapse" id="collapseExample">
<form class="search-form">
<input type="text" class="form-control" id="search-text" placeholder="Search">
<button type="submit" class="btn btn-default search-btn btn-success btn-sm">খুঁজুন</button>
</form>
</div>
</div>
</div>
</div>
</div>
<!--Menu End-->

<div class="DHeaderMenu MobileMenuShow" id="myHeader2">
<div class="container TopMenu">
<div class="row">
<div class="col-sm-12">
<div class="DLogoMobile display-flex">
<div class="mr-auto menu-left">
<i class="fa fa-bars show"></i>
<i class="fa fa-times hide" aria-hidden="true"></i>
</div>
<div class="mr-auto LogoDate">
<a href="/"><img src="{{asset($header->logo)}}" alt="{{$datasite->site_title}}" title="{{$datasite->site_title}}" class="img-fluid"></a>
</div>
</div>
</div>
</div>
</div>
<div class="container MobileMenu hide">
<div class="row LiveViewMenu">
<div class="col-xl">
<div class="MobileMenuTop">
<div class="row pt-2 pb-3">
<div class="col-md pl-3" id="go_up">
<ul>
	@foreach ($menu as $menumobile)

	<li class="nav-item"><a class="nav-link" href="{{URL::to('/posts/'.$menumobile->id.'/'.$menumobile->menuname)}}">{{$menumobile->menuname}}</a></li>
	@endforeach

</ul>
</div>

</div>
</div>
</div>
</div>
</div>
</div>
</header>

<!--Backend Developed  -->

@yield('webcontent')



<footer>
	@php
		$footercontent=DB::table('footer')->first();
	@endphp
    <div class="DFooterTop">
        <div style="width:100%; border-top: 1px solid #fff; padding:5px;"> </div>
        <div style="width:100%; border-top: 1px solid #fff; padding:10px;"> </div>
        <div class="container">
            <div class="row">
                <div class="col-sm-4 border-right-inner">
                    <div class="row h-100">
                        <div class="col-sm-12 m-auto">
                            <div class="DFLogo mb-4">
                                <a href="/"><img src="{{asset($header->logo)}}" alt="{{$datasite->site_title}}" title="{{$datasite->site_title}}" class="img-fluid"></a>
                            </div>
                            <p>{!!$footercontent->section1!!}</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4 text-center border-right-inner">
                    <div class="row h-100">
                        <div class="col-sm-12 m-auto">
                            <div class="AddressInfo">
<p>{!!$footercontent->section2!!}</p>
</div></div></div>
</div>
<div class="col-sm-4 text-center">
<div class="row h-100"><div class="col-sm-12 m-auto"><div class="AddressInfo">
<p>{!!$footercontent->section3!!}</p>
</div></div></div>
</div>
</div>
</div>
</div>
<div class="DFooterBottom">
<div class="container">
<div class="row"><div class="col-sm-12 text-center">
<p class="pb-2">{!!$footercontent->footertext!!}</p>
</div></div>
</div>
</div>
</footer>
<div id="back_to_top" class="back_to_top on"> <a href="#go_up"> <span class="go_up" ><i style="" class="fa fa-arrow-up"></i></a></span></div>
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v12.0" nonce="4Jbxlc1M"></script>
<script data-cfasync="false" src="cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
<script type="text/javascript" src="{{asset('public/fontend/ajax/libs/jquery/2.2.4/jquery.min.js')}}"></script>
<script type="text/javascript" src="{{asset('public/fontend/js/bootstrap/4.3.1/js/bootstrap.min.js')}}"></script>
<script type="text/javascript" src="{{asset('public/fontend/common/js/popper.min.js')}}"></script>
<script type="text/javascript" src="{{asset('public/fontend/common/js/eMythMakers.js')}}"></script>
<script type="text/javascript" src="{{asset('public/fontend/js/addthis_widget.js')}}"></script>
<script type="text/javascript" src="{{asset('public/fontend/common/slick-1.8.1/slick/slick.min.js')}}"></script>
<script type="text/javascript" src="{{asset('public/fontend/jQuery.loadScroll.js')}}"></script>
<script type="text/javascript">
$('#home-slider').on('slide.bs.carousel', function (e){
var slideFrom=$(this).find('.active').index();
var slideTo=$(e.relatedTarget).index();
	$('.list-group-item').eq(slideFrom).removeClass('active');
	$('.list-group-item').eq(slideTo).addClass('active');
});
jQuery(document).ready(function(){
	jQuery('#navbarNav .navbar-nav .nav-item').removeClass('active');
	jQuery('#navbarNav .navbar-nav .dropdown-menu ul.nav li').removeClass('active');
	jQuery('#navbarNav .navbar-nav .nav-item .nav-link#home').parent().addClass('active');
});
//For Lazy Load
$(function(){
	//Custom fadeIn Duration
	$('img').loadScroll(300);
});
</script>
<script src="{{asset('public/js/bangladatetoday.min.js')}}"></script>
<script>dateToday('date-today', 'bangla');</script>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>

<!-- Initialize Slider -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new Swiper('.sportsSlider', {
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            speed: 800,
            slidesPerView: 1,
            spaceBetween: 15,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
                dynamicBullets: true,
            },
            breakpoints: {
                576: { slidesPerView: 2 },
                768: { slidesPerView: 3 },
                992: { slidesPerView: 4 }
            },
            // No arrows
            navigation: false
        });
    });
</script>

</body>

<!--Backend Developed  -->
</html>