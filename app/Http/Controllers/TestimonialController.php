<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
 
    public function index()
    {
        $test = Testimonial::all();
        return view('backend.testimonial.index', compact('test'));
    }

    
    public function create()
    {
        return view('backend.testimonial.create');
    }

  
    public function store(Request $request)
    {
         $request->validate([
        'name' => 'required|string|max:255',
        'company' => 'required|string|max:255',
        'desc' => 'required|string',
        // 'image' => 'required|mimes:jpeg,png,jpg,gif',
    ]);
        
         if($request->hasFile('image')){
            $image = time().'.'.$request['image']->getClientOriginalExtension();
            $location = public_path('images/testimonial');
            $request['image']->move($location, $image);

        }
        
        $testimonial = new Testimonial();
        $testimonial->name = $request['name'];
        $testimonial->company = $request['company'];
        $testimonial->image= $image;
        $testimonial->description = $request['desc'];
        $testimonial->status = $request['status'];
        $testimonial->save();

        return redirect()->route('testimonial.index')->with('success','Testimonial Add Successfully');
    }

  
    public function show(Testimonial $testimonial)
    {
        //
    }

   
    public function edit($id)
    {
        $test = Testimonial::findOrfail($id);
        return view('backend.testimonial.edit', compact('test'));
    }

  
    public function update(Request $request, $id)
    {

         $request->validate([
        'name' => 'required|string|max:255',
        'company' => 'required|string|max:255',
        'desc' => 'required|string',
        // 'image' => 'required|mimes:jpeg,png,jpg,gif',
    ]);

         if($request->hasFile('image')){
            $image = time().'.'.$request['image']->getClientOriginalExtension();
            $location = public_path('images/testimonial');
            $request['image']->move($location, $image);

        }

        $testimonial = Testimonial::findOrfail($id);
        $testimonial->name = $request['name'];
        $testimonial->company = $request['company'];
        $testimonial->image= $image;
        $testimonial->description = $request['desc'];
        $testimonial->status = $request['status'];
        $testimonial->save();

        return redirect()->route('testimonial.index')->with('success', 'Testimonial update Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $test = Testimonial::findOrfail($id);
        $test->delete();

        return redirect()->route('testimonial.index')->with('success', 'Testimonial Delete Successfully');
}
}