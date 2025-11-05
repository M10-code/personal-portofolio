<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $about = About::all();
        return view('backend.about.index', compact('about'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.about.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    
          if($request->hasFile('image')){
            $image = time().'.'.$request['image']->getClientOriginalExtension();
            $location = public_path('images/about');
            $request['image']->move($location, $image);
            
          }
        
        $about = new About();
        $about->name = $request['name'];
        $about->image = $image;
        $about->email = $request['email'];
        $about->phone = $request['phone'];
        $about->website = $request['website'];
        $about->age = $request['age'];
        $about->education = $request['education'];
        $about->address = $request['address'];
        $about->freelance = $request['freelance'];
        $about->desc = $request['description'];
        $about->status = $request['status'];
        $about->save();

        return redirect()->route('about.index')->with('success','About Add successfully');

    }

    /**
     * Display the specified resource.
     */
    public function show(About $about)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $about = About::findOrfail($id);
        return view('backend.about.edit', compact('about'));
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        
         if($request->hasFile('image')){
            $image = time().'.'.$request['image']->getClientOriginalExtension();
            $location = public_path('images/about');
            $request['image']->move($location, $image);
            
          }

        $about = About::findOrfail($id);
         $about->name = $request['name'];
        $about->image = $image;
        $about->email = $request['email'];
        $about->phone = $request['phone'];
        $about->website = $request['website'];
        $about->age = $request['age'];
        $about->education = $request['education'];
        $about->address = $request['address'];
        $about->freelance = $request['freelance'];
        $about->desc = $request['description'];
        $about->status = $request['status'];
        $about->save();

        return redirect()->route('about.index')->with('success', 'About update successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $about = About::findOrfail($id);
        $about->delete();

        return redirect()->route('about.index')->with('success','About delete successfully');
    }
}
