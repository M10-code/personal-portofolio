<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $project = Project::all();
        return view('backend.project.index', compact('project'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.project.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       

         if($request->hasFile('image')){
            $images = time().'.'.$request['image']->getClientOriginalExtension();
            $location = public_path('images/project');
            $request['image']->move($location, $images);
          

        }
         $project = new Project();
        $project->title = $request['title'];
        $project->name = $request['name'];
          $project->image = $images; 
        $project->stauts = $request['status'];
        $project->save();

        return redirect()->route('project.index')->with('success', 'Project Add Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $project = Project::findOrfail($id);
        return view('backend.project.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $project = Project::findOrfail($id);
         if($request->hasFile('image')){
            $images = time().'.'.$request['image']->getClientOriginalExtension();
            $location = public_path('images/project');
            $request['image']->move($location, $images);

        }

        
        $project->title = $request['title'];
        $project->name = $request['name'];
        $project->image = $images; 
        $project->stauts = $request['status'];
        $project->save();

        return redirect()->route('project.index')->with('success', 'Project update successfully');
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
        $project = Project::findOrfail($id);
        $project->delete();

        return redirect()->route('project.index')->with('success', 'Project delete successfully');
    }
}
