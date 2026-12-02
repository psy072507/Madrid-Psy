<?php
namespace App\Http\Controllers;

class TestController extends Controller
{
    public function home()
    {
        return view('Home');
    }

    public function aboutUs()
    {
        return view('AboutUs');
    }

    public function contactUs()
    {
        return view('ContactUs');
    }

    public function login()
    {
        return view('Login');
    }
}
