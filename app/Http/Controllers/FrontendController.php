<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Slider;
use App\Models\Project;
use App\Models\Testimonial;
use App\Models\Service;
use App\Models\About;


class FrontendController extends Controller
{
    public function welcome(){
        $slider = Slider::all();
        $project = Project::all();
        $test = Testimonial::all();
        $service = Service::all(); 
        $about = About::all();

        return view('frontend.welcome', compact('slider','project','test','service','about'));

    }

    public function about(){
        return view('frontend.about');
    }
    

   
}
