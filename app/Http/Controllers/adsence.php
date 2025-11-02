<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;

class adsence extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        $data = DB::table('aboutus')->first();
        return view('backend.page.aboutus',compact('data'));
    } 

    public function update(Request $request,$id){
        $data=array();
        $data['heading']=$request->heading;
        $data['content']=$request->content;
        DB::table('aboutus')->where('id',$id)->update($data);
        return redirect()->route('aboutuspage')->with('message', 'Sucessfully Updated!');
    }

}
