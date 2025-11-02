<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class footercontroller extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index(){
        $data = DB::table('footer')->orderBy('id','DESC')->first();
        return view('backend.footer.index', compact('data'));
        
    }

    public function update(Request $request,$id){
        $data=array();
        $data['section1']=$request->section1;
        $data['section2']=$request->section2;
        $data['section3']=$request->section3;
        $data['footertext']=$request->footertext;
        DB::table('footer')->where('id',$id)->update($data);
        return redirect()->route('footer')->with('message', 'Sucessfully Updated!');

    }

}
