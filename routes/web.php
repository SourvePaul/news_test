<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\backend\generalcontroller;
use App\Http\Controllers\logoutcontroller;
use App\Http\Controllers\backend\menucontroller;
use App\Http\Controllers\backend\blogcontroller;
use App\Http\Controllers\backend\footercontroller;
use App\Http\Controllers\backend\seocontroller;
use App\Http\Controllers\backend\submenucontroller;
use App\Http\Controllers\backend\postcontroller;
use App\Http\Controllers\backend\headercontroller;
use App\Http\Controllers\backend\extracontroller;
use App\Http\Controllers\backend\adcontroller;
use App\Http\Controllers\adsence;
use App\Http\Controllers\privacycontroller;
use App\Http\Controllers\contact_uscontroller;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/reset-password', function () {
    return view('welcome');
});
Route::get('/all', function () {
    return view('templete.totalnews');
});
Route::get('/all', [extracontroller::class, 'allpsot']);

Route::get('/photo-gallery', function () {
    return view('page.photogallery');
});
Route::get('/video-gallery', function () {
    return view('page.videogallery');
});

//search 
Route::get('/search', [extracontroller::class, 'search'])->name('search');


//aboutus page
Route::get('/aboutus', [adsence::class, 'index'])->name('aboutuspage');
Route::post('/update-aboutus/{id}', [adsence::class, 'update'])->name('update.aboutus');



//privacy page
Route::get('/privacypolicy', [privacycontroller::class, 'index'])->name('privacypolicy');
Route::post('/update-privacypolicy/{id}', [privacycontroller::class, 'update'])->name('update.privacypolicy');

//Contact page
Route::get('/contactus', [contact_uscontroller::class, 'index'])->name('contactus');
Route::post('/update-contactus/{id}', [contact_uscontroller::class, 'update'])->name('update.contactus');

//fontpage about us
Route::get('/privacy-policy', function () {
    return view('templete.privacypolicy');
});

Route::get('/about-us', function () {
    return view('templete.aboutusfpage');
});

Route::get('/contact-us', function () {
    return view('templete.contactus');
});


Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/logout', [logoutcontroller::class, 'outlog'])->name('outlog');


//Update User
Route::get('/user', [postcontroller::class, 'userindex'])->name('userupdate');
Route::post('/update-users/{id}', [postcontroller::class, 'updateuser'])->name('update.user');



//Menu
Route::get('/menu', [menucontroller::class, 'index'])->name('menu');
Route::get('/menu', [menucontroller::class, 'index'])->name('menu');
Route::post('/menustore', [menucontroller::class, 'store'])->name('menu.store');
Route::get('/delete-menu/{id}', [menucontroller::class, 'distroy'])->name('distroy');
Route::get('/edit-menu/{id}', [menucontroller::class, 'editshow'])->name('edit');
Route::post('/update-menu/{id}', [menucontroller::class, 'update'])->name('update');




//submenu 
Route::get('/submenu', [submenucontroller::class, 'index'])->name('submenu');
Route::post('/submenustore', [submenucontroller::class, 'store'])->name('submenu.store');
Route::get('/delete-submenu/{id}', [submenucontroller::class, 'distroy'])->name('submenudistroy');
Route::get('/edit-submenu/{id}', [submenucontroller::class, 'editshow'])->name('submenuedit');


//post 
Route::get('/post/all', [postcontroller::class, 'index'])->name('postall');
Route::get('/insert/post', [postcontroller::class, 'pagepost'])->name('insert.post');
Route::post('/store-post', [postcontroller::class, 'store'])->name('store.post');
Route::get('/delete-post/{id}', [postcontroller::class, 'distroy'])->name('delete.post');
Route::get('/edit-post/{id}', [postcontroller::class, 'edit'])->name('edit.post');
Route::post('/update-post/{id}', [postcontroller::class, 'update'])->name('update.post');



//Header
Route::get('/header', [headercontroller::class, 'index'])->name('insert.header');
Route::post('/update-header/{id}', [headercontroller::class, 'update'])->name('update.header');


//Footer
Route::get('/footer', [footercontroller::class, 'index'])->name('footer');
Route::post('/update-footer/{id}', [footercontroller::class, 'update'])->name('update.footer');


//allpost
Route::get('/posts/{id}/{menuname}', [extracontroller::class, 'allnews']);
Route::get('/postss/{id}/{submenuname}', [extracontroller::class, 'allnewsub']);

//singlepost
Route::get('/view-post/{id}/{slug}', [extracontroller::class, 'singlepost']);

//single video post
Route::get('/view-video/{id}/{videoslug}', [extracontroller::class, 'singlevideopost']);


//ad
Route::get('/photogallery', [adcontroller::class, 'photogallry'])->name('photog');
Route::get('/home-page-ad', [adcontroller::class, 'index'])->name('homead');
Route::post('/store-ad', [adcontroller::class, 'store'])->name('store.ad');
Route::get('/delete-ad/{id}', [adcontroller::class, 'distroy'])->name('delete.ad');
Route::get('/edit-ad/{id}', [adcontroller::class, 'edit'])->name('edit.ad');
Route::post('/update-ad/{id}', [adcontroller::class, 'update'])->name('update.ad');



//jason data
Route::get('/get/subcat/{cat_id}', [postcontroller::class, 'getsubcat']);


//Seo
Route::get('/seo', [seocontroller::class, 'index'])->name('seo');
Route::post('/update-the-page/{id}', [seocontroller::class, 'updateseo'])->name('update.seo');


