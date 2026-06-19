<?php

namespace App\Http\Controllers\Admin;

use App\Models\Blog;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::all();
        return view("admin.blogs.index", compact("blogs"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.blogs.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' =>'required',
            'content'=> 'required',
            'image' => 'nullable|image'
            ]);
            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('blogs', 'public');

    }
    Blog::create([
        'title'=> $request->title,
        'content'=> $request->content,
        'image'=> $imagePath
        ]);
        return redirect()->route('blogs.index')->with('success','Blog successfully added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        return view('admin.blogs.show', compact('blog'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        return view('admin.blogs.edit', compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title'=> 'required',
            'content'=> 'required',
            'image'=> 'nullable|image'
         ]);
         $imagePath =$blog->image;
         if($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blogs', 'public');
         }
         $blog->update([
            'title'=> $request->title,
            'content'=> $request->content,
            'image'=> $imagePath
            ]);
         return redirect()->route('blogs.index')
         ->with('success','Blog Successfully updated!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        $blog->delete();
        return redirect()->route('blogs.index')->with('success','Blog successfully deleted!');
    }
}
