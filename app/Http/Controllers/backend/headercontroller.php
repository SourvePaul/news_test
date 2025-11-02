<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Image;

class headercontroller extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index(){
        $data = DB::table('header')->orderBy('id','DESC')->first();
        return view('backend.header.index', compact('data'));
        
    }




//Update Header
public function update(Request $request,$id)
{
    
    $data=array();
    $data['facebook']=$request->facebook;
    $data['twitter']=$request->twitter;
    $data['youtube']=$request->youtube;
    $data['fbembed']=$request->fbembed;
    $data['instagram']=$request->instagram;
    $image=$request->logo;
      $oldimage=$request->oldimage;  //public/postimages/1154654.jpg;
      if ($image) {
           $image_one= uniqid().'.'.$image->getClientOriginalExtension();    //123123.jpg
           Image::make($image)->resize(220,76)->save('public/image/'.$image_one);    //   public/postimages/123123.jpg
           $data['logo']='public/image/'.$image_one;   //   public/postimages/123123.jpg
           DB::table('header')->where('id',$id)->update($data);
           unlink($oldimage);
           return redirect()->route('insert.header')->with('message', 'Sucessfully Updated!');
     }
         $data['logo'] = $oldimage;
           DB::table('header')->where('id',$id)->update($data);
           return redirect()->route('insert.header')->with('message', 'Sucessfully Updated!');


}



}
