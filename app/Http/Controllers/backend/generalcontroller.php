<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
Use Image;
use Auth;
use Hash;
use App\User;
use DB;

class generalcontroller extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function contactsre(){
        $data = DB::table('contactmessage')->get();
        return view('backend.contact.index', compact('data'));
    }

    public function deletecontactmgz($id){
        DB::table('contactmessage')->where('id', $id)->delete();
        return redirect()->back()->with('message', 'Sucessfully Deleted!');
    }
    public function jointeamrequest(){
        return view ('backend.others.jointeaminfo');
    }
    public function deletejoinourteam($id){
        DB::table('jointeam')->where('id', $id)->delete();
        return redirect()->back()->with('message', 'Sucessfully Deleted!');
    }


    
    public function index(){
        return view ('backend.header.headertop');
    }
    
    public function donateinfo(){
        return view ('backend.others.donateinfo');
    }

    public function imageupload(Request $request){
        $data=array();
        $image=$request->topheadeimg;
        if ($image) {
            $image_one= uniqid().'.'.$image->getClientOriginalExtension();    //123123.jpg
             Image::make($image)->resize(1350,150)->save('public/image/'.$image_one);    //   public/postimages/123123.jpg
             $data['topheadeimg']='public/image/'.$image_one;   //   public/postimages/123123.jpg
              DB::table('topheaderimage') ->insert($data);
              return redirect()->back()->with('message', 'Sucessfully Uploaded!');
            }else{
          return Redirect()->back();
        }
        
    }
    
    
    public function deletedonateinfo($id){
        DB::table('donatepeople')->where('id', $id)->delete();
        return redirect()->back()->with('message', 'Sucessfully Deleted!');
    }
    
    public function distroy($id){
        $post = DB::table('topheaderimage')->where('id',$id)->first();
        unlink($post->topheadeimg);
        DB::table('topheaderimage')->where('id',$id)->delete();
        return redirect()->back()->with('message', 'Sucessfully Deleted!');
    }
    public function editview($id){
        $post = DB::table('topheaderimage')->where('id',$id)->get();
        return view('backend.header.edit', compact('post'));
    }
    public function editdonatepainstr($id){
        $data = DB::table('paymentinstruction')->where('id',$id)->first();
        return view('backend.others.editdonateedit', compact('data'));
    }
    
    public function update(Request $request,$id){
        $data=array();
        
        $oldimage=$request->oldimage;
        $image=$request->topheadeimg;
        if ($image) {
            $image_one= uniqid().'.'.$image->getClientOriginalExtension();    //123123.jpg
            Image::make($image)->resize(1350,150)->save('public/image/'.$image_one);    //   public/postimages/123123.jpg
            $data['topheadeimg']='public/image/'.$image_one;   //   public/postimages/123123.jpg
            DB::table('topheaderimage')->where('id',$id)->update($data);
            unlink($oldimage);
            return redirect()->route('headertop')->with('message', 'Sucessfully Updated!');
        }
        $data['topheadeimg'] = $oldimage;
        DB::table('topheaderimage')->where('id',$id)->update($data);
        return redirect()->route('headertop')->with('message', 'Sucessfully Updated!');
        
        
    }
    
    public function updatedonatepayins(Request $request,$id){
        $data=array();
        $oldimage=$request->oldimage;
        $image=$request->image;
        if ($image) {
            $image_one= uniqid().'.'.$image->getClientOriginalExtension();    //123123.jpg
            Image::make($image)->resize(1350,150)->save('public/image/'.$image_one);    //   public/postimages/123123.jpg
            $data['image']='public/image/'.$image_one;   //   public/postimages/123123.jpg
            DB::table('paymentinstruction')->where('id',$id)->update($data);
            unlink($oldimage);
            return redirect()->route('donate-info')->with('message', 'Sucessfully Updated!');
        }
        $data['image'] = $oldimage;
        DB::table('paymentinstruction')->where('id',$id)->update($data);
        return redirect()->route('donate-info')->with('message', 'Sucessfully Updated!');
    }
    
    
    
    public function updateembeddedmap(Request $request,$id){
        $data=array();
        $data['map']=$request->map;
        $data['facebookurl']=$request->facebookurl;
        $data['twitterurl']=$request->twitterurl;
        $data['youtubeurl']=$request->youtubeurl;
        $data['copyrighttext']=$request->copyrighttext;
        DB::table('contactmap')->where('id',$id)->update($data);
        return redirect()->back()->with('message', 'Sucessfully Updated!');
        
        
    }

    
    
    //User Role
    
    public function inserturser(){
        return view('backend.role.index');
    }
    
    public function storeuser(Request $request){
        $data=array();
        $data['name']=$request->name;
        $data['email']=$request->email;
        $data['password']=Hash::make($request->password);
        $data['seo']=$request->seo;
        $data['headertop']=$request->header;
        $data['menu']=$request->menu;
        $data['addpage']=$request->page;
        $data['contact']=$request->contact;
        $data['gallery']=$request->gallery;
        $data['slider']=$request->slider;
        $data['premsz']=$request->prdntmsgz;
        $data['activemember']=$request->activemember;
        $data['blog']=$request->blog;
        $data['event']=$request->event;
        $data['others']=$request->others;
        $data['footertop']=$request->footertop;
        $data['userrole']=$request->userrole;
        $data['type']=0;
        DB::table('users')->insert($data);
        return redirect()->back()->with('message', 'Sucessfully User Added!');
    }
    public function updateuser(Request $request, $id){
        $data=array();
        $data['name']=$request->name;
        $data['email']=$request->email;
        $data['seo']=$request->seo;
        $data['headertop']=$request->header;
        $data['menu']=$request->menu;
        $data['addpage']=$request->page;
        $data['contact']=$request->contact;
        $data['gallery']=$request->gallery;
        $data['slider']=$request->slider;
        $data['premsz']=$request->prdntmsgz;
        $data['activemember']=$request->activemember;
        $data['blog']=$request->blog;
        $data['event']=$request->event;
        $data['others']=$request->others;
        $data['footertop']=$request->footertop;
        $data['userrole']=$request->userrole;
        $data['type']=0;
        DB::table('users')->where('id',$id)->update($data);
        return redirect()->route('insertuser')->with('message', 'Sucessfully User Updated!');
    }
     
    public function deleteuser($id){
        DB::table('user')->where('id', $id)->delete();
        return redirect()->back()->with('message', 'Sucessfully Deleted!');
    }


    public function edituser($id){
        $userdata=DB::table('users')->where('id', $id)->first();
        return view('backend.role.edit', compact('userdata'));
    }







}
