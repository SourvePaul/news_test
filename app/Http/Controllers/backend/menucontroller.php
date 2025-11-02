<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
Use DB;

class menucontroller extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        $data = DB::table('menu')->orderBy('id','DESC')->get();
        return view('backend.menu.index', compact('data'));
        
    }

    public function store(Request $request){
        $data=array();
        $data['menuname']=$request->menuname;
        $data['subm']=$request->subm;
        DB::table('menu')->insert($data);
        return redirect()->route('menu')->with('message', 'Sucessfully Added!');
 
    }

    public function distroy($id){
        DB::table('menu')->where('id', $id)->delete();
        return redirect()->route('menu')->with('message','Sucessfully Delete!');
    }

    public function editshow($id){
        $data = DB::table('menu')->where('id', $id)->first();
         return view('backend.menu.edit',compact('data'));
     }

     public function update(Request $request,$id){
        $data = array();
        $data["menuname"]=$request->menuname;
        $data['subm']=$request->subm;
        DB::table('menu')->where('id', $id)->update($data);
        return redirect()->route('menu')->with('message','Sucessfully update!');
     }
}
