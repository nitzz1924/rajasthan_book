<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebsiteViews extends Controller
{
    public function home()
    {
        return view('Website.index');
    }
    public function about()
    {
        return view('Website.about');
    }
    public function blogs()
    {
        return view('Website.blog');
    }
    public function contact()
    {
        return view('Website.contactus');
    }
}
