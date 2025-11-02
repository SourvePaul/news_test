<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Image;
use Auth;
use Hash;

class postcontroller extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        $postdata = DB::table('post')->Join('menu','post.cat_id','menu.id')->select('menu.menuname','post.*')->orderBy('id','DESC')->limit(50)->get();
        $menu = DB::table('menu')->get();
        return view('backend.post.index', compact('postdata','menu'));
        
    }
    public function pagepost(){
        $postdata = DB::table('post')->Join('menu','post.cat_id','menu.id')->select('menu.menuname','post.*')->orderBy('id','DESC')->get();
        $menu = DB::table('menu')->get();
        return view('backend.post.insert', compact('postdata','menu'));
        
    }


    public function store(Request $request){
        $data=array();
        $data['title']=$request->title;
        $data['details']=$request->details;
        $data['excerpt']=$request->excerpt;
        $data['cat_id']=$request->cat_id;
        $data['user_id']= Auth::id();
        $data['sub_cat_id']=$request->sub_cat_id;
        $data['post_tags']=$request->post_tags;
        $data['headline']=$request->headline;
        $data['popular']=$request->popular;
        $data['post_date']= $request->post_date;
        $data['video_url']= $request->video_url;
        $data['video_gallery']= $request->video_gallery;
        $data['post_time']= $request->post_time;
        $data['publish']= $request->publish;
        $data['author_name']= $request->author_name;
        $image=$request->thumbnail;
        if ($image) {
             $file_name= uniqid().'.'.$image->getClientOriginalExtension();    //123123.jpg
             $file_path= time().'.'.$image->getClientOriginalExtension();
             $image_resize = Image::make($image->getrealpath())->resize(660,400); 
             $image_resize->save('public/image/'.$file_path);   
             $watermark = Image::make('public/image/watermark.jpg');
             $image_resize->insert($watermark, 'bottom');
             $image_resize->save('public/image/'.$file_name);
             $data['thumbnail']='public/image/'.$file_path;   //   public/postimages/123123.jpg
             $data['watermark']='public/image/'.$file_name;   //   public/postimages/123123.jpg
              DB::table('post') ->insert($data);
              return redirect()->route('postall')->with('message', 'Sucessfully Added Post!');
        }else{
          return Redirect()->back();
        }
    }


//Delete post
public function distroy($id){
    $post = DB::table('post')->where('id',$id)->first();
    unlink($post->thumbnail);
    unlink($post->watermark);
    DB::table('post')->where('id',$id)->delete();
    return redirect()->back()->with('message', 'Sucessfully Deleted!');
}

//Edit Show
public function edit($id)
{
       $post=DB::table('post')->where('id',$id)->first();
       $menu=DB::table('menu')->get();
       return view('backend.post.edit',compact('post','menu'));

}



//Update Header
public function update(Request $request,$id)
{
    
    $data=array();
    $data['title']=$request->title;
    $data['details']=$request->details;
    $data['excerpt']=$request->excerpt;
    $data['cat_id']=$request->cat_id;
    $data['user_id']= Auth::id();
    $data['sub_cat_id']=$request->sub_cat_id;
    $data['post_tags']=$request->post_tags;
    $data['headline']=$request->headline;
    $data['popular']=$request->popular;
    $data['post_date']= $request->post_date;
    $data['video_url']= $request->video_url;
    $data['video_gallery']= $request->video_gallery;
    $data['post_time']= $request->post_time;
    $data['publish']= $request->publish;
    $data['author_name']= $request->author_name;
    $image=$request->thumbnail;
    $oldimage=$request->oldimage;  //public/postimages/1154654.jpg;
    $oldwatermark=$request->oldwatermark;  //public/postimages/1154654.jpg;
    if ($image) {
        $file_name= uniqid().'.'.$image->getClientOriginalExtension();    //123123.jpg
        $file_path= time().'.'.$image->getClientOriginalExtension();
        $image_resize = Image::make($image->getrealpath())->resize(660,400); 
        $image_resize->save('public/image/'.$file_path);   
        $watermark = Image::make('public/image/watermark.jpg');
        $image_resize->insert($watermark, 'bottom');
        $image_resize->save('public/image/'.$file_name);
        $data['thumbnail']='public/image/'.$file_path;   //   public/postimages/123123.jpg
        $data['watermark']='public/image/'.$file_name;   //   public/postimages/123123.jpg
           DB::table('post')->where('id',$id)->update($data);
           unlink($oldimage);
           unlink($oldwatermark);
           return redirect()->route('postall')->with('message', 'Sucessfully Updated!');
     }
        $data['thumbnail'] = $oldimage;
        $data['watermark'] = $oldwatermark;
        DB::table('post')->where('id',$id)->update($data);
        return redirect()->route('postall')->with('message', 'Sucessfully Updated!');


}



//User Index

    public function userindex(){
        $usersdata = DB::table('users')->first();
        return view('backend.users.index', compact('usersdata'));
    }


//Update User
public function updateuser(Request $request,$id)
{
    
    $data=array();
    $data['name']=$request->name;
    $data['email']=$request->email;
    $data['password']=Hash::make($request->password);
    DB::table('users')->where('id',$id)->update($data);
    return redirect()->route('userupdate')->with('message', 'Sucessfully Updated!');


}


//Jason Data return 
public function getsubcat($cat_id){
    $sub = DB::table('submenu')->where('menu_id',$cat_id)->get();
    return response()->json($sub);
}


}
