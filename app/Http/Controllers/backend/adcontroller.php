<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Image;

class adcontroller extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    
    

    public function photogallry(){
        $data = DB::table('ad')->orderBy('id','DESC')->get();
        return view('backend.ad.index', compact('data'));
    }
    

    public function index(){
        $data = DB::table('ad')->orderBy('id','DESC')->get();
        return view('backend.ad.index', compact('data'));
    }
    public function store(Request $request){
        $data=array();
        $data['heading']=$request->heading;
        $data['topheader1']=$request->topheader1;
        $data['topheader2']=$request->topheader2;
        $data['headsidead1']=$request->headsidead1;
        $data['headsidead2']=$request->headsidead2;
        $data['headsidead3']=$request->headsidead3;
        $data['tirtoad1']=$request->tirtoad1;
        $data['tirtoad2']=$request->tirtoad2;
        $data['singlepagead']=$request->singlepagead;
        $data['catarcivead']=$request->catarcivead;
        $data['adcode']=$request->adcode;
        DB::table('ad') ->insert($data);
        return redirect()->back()->with('message', 'Sucessfully Added!');
  
    }

    //Delete post
    public function distroy($id){
        DB::table('ad')->where('id',$id)->delete();
        return redirect()->back()->with('message', 'Sucessfully Deleted!');
    }
    //Edit Show
    public function edit($id)
    {
        $editad=DB::table('ad')->where('id',$id)->first();
        return view('backend.ad.edit',compact('editad'));

    }


    //Update Header
public function update(Request $request,$id)
{
    
    $data=array();
    $data['heading']=$request->heading;
    $data['topheader1']=$request->topheader1;
    $data['topheader2']=$request->topheader2;
    $data['headsidead1']=$request->headsidead1;
    $data['headsidead2']=$request->headsidead2;
    $data['headsidead3']=$request->headsidead3;
    $data['tirtoad1']=$request->tirtoad1;
    $data['tirtoad2']=$request->tirtoad2;
    $data['singlepagead']=$request->singlepagead;
    $data['catarcivead']=$request->catarcivead;
    $data['adcode']=$request->adcode;
    DB::table('ad')->where('id',$id)->update($data);
    return redirect()->route('homead')->with('message', 'Sucessfully Updated!');


}




}
