<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coffee;
use App\Models\About;
use App\Models\Blog;

class FrontendController extends Controller
{
    public function home()
    {
        $coffees =Coffee::all();
         $blogs = Blog::all();
         $about = About::first();
        return view("frontend.home", compact("coffees", "blogs","about"));
    }

    public function about()
    {
        $about = About::first();
        return view("frontend.about", compact('about'));
    }

    public function coffees()
    {
        $coffees =Coffee::all();
        return view("frontend.coffees", compact("coffees"));
    }

    public function review()
    {
        return view("frontend.review");
    }

    public function blog()
    {
        $blogs = Blog::all();
        return view("frontend.blog", compact("blogs"));
    }

    public function show($id)
    {
$coffee = Coffee::findOrFail($id);
return view("frontend.coffee", compact("coffee"));
    }
    public function showBlog($id) {
    $blog = Blog::findOrFail($id);
    return view('frontend.blog_detail', compact('blog'));
}
}