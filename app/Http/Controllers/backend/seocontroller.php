<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Image;

class seocontroller extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        $data = DB::table('seo')->first();
        return view('backend.seo.index',compact('data'));
    } 


    public function updateseo(Request $request,$id){
        $data=array();
        $data['site_title']=$request->title;
        $data['description']=$request->description;
        $data['keyword']=$request->keyword;
        $data['author']=$request->author;
        $data['google_site_verification']=$request->googlesv;
        $image=$request->image;
        $oldimage=$request->oldimage;
        if ($image) {
             $image_one= uniqid().'.'.$image->getClientOriginalExtension();    //123123.jpg
             Image::make($image)->resize(50,50)->save('public/image/'.$image_one);    //   public/postimages/123123.jpg
             $data['favicon']='public/image/'.$image_one;   //   public/postimages/123123.jpg
              DB::table('seo')->where('id',$id)->update($data);
              unlink($oldimage);
              return redirect()->route('seo')->with('message', 'Sucessfully Updated!');
        }
            $data['favicon'] = $oldimage;
              DB::table('seo')->where('id',$id)->update($data);
              return redirect()->route('seo')->with('message', 'Sucessfully Updated!');
 
 
    }



}
