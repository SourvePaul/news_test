<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
Use DB;

class singlepagecontroller extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        $data = DB::table('singlepage')->orderBy('id','DESC')->get();
        return view('backend.single.index', compact('data'));
    }

    public function store(Request $request){
        $data=array();
        $data['pageheading']=$request->singleheading;
        $data['pagecontent']=$request->singlecontent;
        $data['status']=$request->status;
        DB::table('singlepage')->insert($data);
        return redirect()->back()->with('message', 'Sucessfully Added!');
    }

    public function update(Request $request,$id){
        $data = array();
        $data['pageheading']=$request->singleheading;
        $data['pagecontent']=$request->singlecontent;
        $data['status']=$request->status;
        DB::table('singlepage')->where('id', $id)->update($data);
        return redirect()->route('singlepage')->with('message','Sucessfully update!');
     }

    public function distroy($id){
        DB::table('singlepage')->where('id', $id)->delete();
        return redirect()->route('singlepage')->with('message','Sucessfully Delete!');
    }

    public function editshow($id){
        $data = DB::table('singlepage')->where('id', $id)->first();
         return view('backend.single.edit',compact('data'));
     }

    public function viewspage($id,$slug){
        $data = DB::table('singlepage')
        ->where('singlepage.id',$id)
        ->first();
        return view('page.single', compact('data'));

     }

}
