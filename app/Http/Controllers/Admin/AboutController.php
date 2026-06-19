<?php

namespace App\Http\Controllers\Admin;
use App\Models\About;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $abouts = About::all();
        return view("admin.abouts.index", compact("abouts"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.abouts.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' =>'required',
            'description' => 'required',
            'image' => 'nullable|image'
        ]);
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('abouts','public');
    }
    About::create([
        'title'=> $request->title,
        'description'=> $request->description,
        'image' => $imagePath
    ]);
    return redirect()->route('abouts.index')
    ->with('success','About successfully added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(About $about)
    {
        return view("admin.abouts.show", compact("about"));
    }
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(About $about)
    {
        return view("admin.abouts.edit", compact("about"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, About $about)
    {
        $request->validate([
        'title' =>'required',
        'description'=> 'required',
        'image'=> 'nullable|image'
        ]);
        $imagePath = $about->image;
        if($request->hasFile('image'))  {
            $imagePath = $request->file('image')->store('abouts','public');
        }
        $about->update([
            'title'=> $request->title,
            'description' => $request->description,
            'image'=> $imagePath
        ]);
        return redirect()->route('abouts.index')
        ->with('success','Abouts successfully updated!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(About $about)
    {
        $about->delete();
        return redirect()->route('abouts.index')->with('success','About successfully deleted!');
    }
    }

