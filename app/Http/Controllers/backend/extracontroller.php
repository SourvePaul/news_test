<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Hash;

class extracontroller extends Controller
{
        //allnews 
    public function allnews($id,$menuname){
        $posts= DB::table('post')->where('cat_id',$id)->orderBy('id','DESC')->simplePaginate(16);
        return view('templete.allnews', compact('posts'));
    }
    public function allpsot(){
        $posts= DB::table('post')->orderBy('id','DESC')->simplePaginate(16);
        return view('templete.totalnews', compact('posts'));
    }
    public function allnewsub($id,$submenuname){
        $subposts= DB::table('post')->where('sub_cat_id',$id)->orderBy('id','DESC')->simplePaginate(16);
        return view('templete.allnewssub', compact('subposts'));
    }

    public function singlepost($id,$slug){
        DB::table('post')->where('post.id',$id)->increment('view', 1);
        $singledata = DB::table('post')->where('post.id',$id)->first();
        return view('templete.single', compact('singledata'));
    }
    
    public function singlevideopost($id,$videoslug){
        $singledatavideo = DB::table('post')->where('post.id',$id)->first();
        return view('templete.videosingle', compact('singledatavideo'));
    }


//search
public function search(Request $request){
    $search = $request->input('search');
        // Search in the title and body columns from the posts table
        $posts = DB::table('post')
        ->where('title', 'LIKE', "%{$search}%")
        ->get();

    // Return the search view with the resluts compacted
    return view('backend.search.search', compact('posts'));

}


    




}
