<?php

namespace App\Http\Controllers;

use App\Models\studentData;
use Illuminate\Http\Request;

class FirstController extends Controller
{
    public function Register(){
        return view("register");
    }
    
    public function Insert(Request $request)  {
        $myobj = new studentData();
        $myobj -> name = $request -> txtname;
        $myobj -> email = $request -> txtemail;
        $myobj -> class = $request -> txtclass;
        $myobj -> save();
        return redirect("register");
        
    }
}
