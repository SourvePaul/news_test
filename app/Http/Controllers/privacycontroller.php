<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class privacycontroller extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        $data = DB::table('privacy_policy')->first();
        return view('backend.page.privecypolici',compact('data'));
    } 
    public function update(Request $request,$id){
        $data=array();
        $data['heading']=$request->heading;
        $data['content']=$request->content;
        DB::table('privacy_policy')->where('id',$id)->update($data);
        return redirect()->route('privacypolicy')->with('message', 'Sucessfully Updated!');
    }
}
