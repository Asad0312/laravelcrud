<?php

namespace App\Http\Controllers;
use App\Models\student;


use Illuminate\Http\Request;
use Spatie\FlareClient\View;

class studentController extends Controller
{
    public function Register() {
        return(view("Register"));
    }
    public function View(Request $request){
        $myobj = new student();
        $myobj->Name =$request->txtname;
        $myobj->Course = $request->txtcourse;
        $myobj->Age= $request->txtage;
        $myobj->save();
        return redirect("register");
        
    }
    public function Fetch() {
        $result = student::all();
        return view("fetch",compact("result"));
    }
}
