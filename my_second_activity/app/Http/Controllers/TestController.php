<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index() {
        return view('Test');
    }

    public function home() {
        return view('Home');
    }
     public function LogIn() {
        return view('LogIn');
    }
     public function ContactUs() {
        return view('ContactUs');
    }
     public function AboutUs() {
        return view('AboutUs');
    }
}
        
        
        
        
