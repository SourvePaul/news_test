<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class submenucontroller extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        $subdata = DB::table('submenu')->Join('menu','submenu.menu_id','menu.id')->select('menu.menuname','submenu.*')->get();
        $menudata = DB::table('menu')->orderBy('id','DESC')->get();
        return view('backend.submenu.index', compact('subdata','menudata'));
        
    }

    public function store(Request $request){
        $data=array();
        $data['submenuname']=$request->submenuname;
        $data['menu_id']=$request->menu_id;
        DB::table('submenu')->insert($data);
        return redirect()->route('submenu')->with('message', 'Sucessfully Added!');
 
    }

    public function distroy($id){
        DB::table('submenu')->where('id', $id)->delete();
        return redirect()->route('submenu')->with('message','Sucessfully Delete!');
    }

    public function editshow($id){
        $data = DB::table('submenu')->where('id', $id)->first();
        $menudata = DB::table('menu')->orderBy('id','DESC')->get();
         return view('backend.submenu.edit',compact('data','menudata'));
     }

}
