<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class contact_uscontroller extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        $data = DB::table('contact_us')->first();
        return view('backend.page.contactus',compact('data'));
    } 
    public function update(Request $request,$id){
        $data=array();
        $data['heading']=$request->heading;
        $data['content']=$request->content;
        DB::table('contact_us')->where('id',$id)->update($data);
        return redirect()->route('contactus')->with('message', 'Sucessfully Updated!');
    }
}
