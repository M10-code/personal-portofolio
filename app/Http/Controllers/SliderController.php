<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $slider = Slider::all();
        return view('backend.slider.index', compact('slider'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.slider.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
           if($request->hasFile('image')){
            $image = time().'.'.$request['image']->getClientOriginalExtension();
            $location = public_path('images/slider');
            $request['image']->move($location, $image);

        }
        $slider = new Slider();
        $slider->name = $request['name'];
        $slider->image = $image;
        $slider->desc = $request['desc'];
        $slider->status = $request['status'];
        $slider->save();

        return redirect()->route('slider.index')->with('success', 'Slider Add successfully' );
    }

    /**
     * Display the specified resource.
     */
    public function show(Slider $slider)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $slider = Slider::findOrfail($id);
        return view('backend.slider.edit', compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
       
          if($request->hasFile('image')){
            $image = time().'.'.$request['image']->getClientOriginalExtension();
            $location = public_path('images/slider');
            $request['image']->move($location, $image);
          }
        $slider = Slider::findOrfail($id);
        $slider->name = $request['name'];
        $slider->image = $image;
        $slider->desc = $request['desc'];
        $slider->status = $request['status'];
        $slider->save();

        return redirect()->route('slider.index')->with('success', 'Slider update successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
        $slider = Slider::find($id);
        $slider->delete();
         return redirect()->route('slider.index')
                     ->with('success', 'Slider Deleted Successfully');

    }
}
