<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Coffee;
use Illuminate\Http\Request;


class CoffeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $coffees = Coffee::all();
        return view("admin.coffees.index", compact("coffees"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.coffees.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->file('image'));

        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'description' => 'required',
            'image' => 'nullable|image'
        ]);
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('coffees', 'public');
        }
        Coffee::create([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $imagePath
        ]);

        return redirect()->route('coffees.index')
            ->with('success', 'Coffee successfully added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Coffee $coffee)
    {
        return view('admin.coffees.show', compact('coffee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Coffee $coffee)
    {
        return view('admin.coffees.edit', compact('coffee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Coffee $coffee)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'description' => 'required',
            'image' => 'nullable|image'
        ]);
        $imagePath = $coffee->image; //Kohne shekil qalir yerinde
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('coffees', 'public');
        }
        $coffee->update([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $imagePath
        ]);

        return redirect()->route('coffees.index')
            ->with('success', 'Coffee successfully updated!');
    }
    public function destroy(Coffee $coffee)
    {
        $coffee->delete();
        return redirect()->route('coffees.index')->with('success','Coffee successfully deleted!');
    }
}
