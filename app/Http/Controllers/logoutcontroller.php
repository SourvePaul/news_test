<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class logoutcontroller extends Controller
{
    public function outlog () {
        //logout user
        auth()->logout();
        // redirect to homepage
        return redirect('/');
    }

}
