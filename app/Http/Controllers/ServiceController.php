<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $service = Service::all(); 
        return view('backend.service.index', compact('service'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.service.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
           if($request->hasFile('image')){
            $profile = time().'.'.$request['image']->getClientOriginalExtension();
            $location = public_path('images/service');
            $request['image']->move($location, $profile);
          }
          $service = new Service();
          $service->name = $request['name'];
          $service->image = $profile;
          $service->desc = $request['desc'];
          $service->status = $request['status'];
          $service->save();

          return redirect()->route('service.index')->with('success','Service Add successfully');

    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $service = Service::findOrfail($id);
        return view('backend.service.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
          if($request->hasFile('image')){
            $image = time().'.'.$request['image']->getClientOriginalExtension();
            $location = public_path('images/service');
            $request['image']->move($location, $image);
          }

          $service = Service::findorfail($id);
          $service->name = $request['name'];
          $service->image = $image;
          $service->desc = $request['desc'];
          $service->status = $request['status'];
          $service->save();

          return redirect()->route('service.index')->with('success','Service update successfully');
          
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $service = Service::findorfail($id);
        $service->delete();
       

        return redirect()->route('service.index')->with('success','Service delete successfully');
    }
}
