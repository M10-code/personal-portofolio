<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{

    /**
     * Show the form for creating a new resource.
     */
        public function create()
        {
            $company = Company::first();
            if($company)
            {
            return view('backend.company.edit', compact('company'));
            }else{
            return view('backend.company.create', compact('company'));
            }
        }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          if($request->hasFile('logo')){
            $images = time().'.'.$request['logo']->getClientOriginalExtension();
            $location = public_path('images/company/logo');
            $request['logo']->move($location, $images);
        }

         if($request->hasFile('favicon')){
            $favicon = time().'.'.$request['favicon']->getClientOriginalExtension();
            $location = public_path('images/company/favicon');
            $request['favicon']->move($location, $favicon);
        }

        $company = new Company();
        $company->name = $request['name'];
        $company->email = $request['email'];
        $company->phone = $request['phone'];
        $company->logo = $images;
        $company->favicon = $favicon ;
        $company->address = $request['address'];
        $company->facebook = $request['facebook'];
        $company->twitter = $request['twitter'];
        $company->youtube = $request['youtube'];
        $company->instagram = $request['instagram'];
        $company->tiktok = $request['tiktok'];
        $company->whatsapp = $request['whatsapp'];
        $company->status = $request['status'];
        $company->save();

        return back();
    }

   
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $company = Company::findOrfail($id);
        return view('backend.company.edit', compact('company'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $company = Company::findOrfail($id);
           if($request->hasFile('logo')){
            $images = time().'.'.$request['logo']->getClientOriginalExtension();
            $location = public_path('images/company/logo');
            $request['logo']->move($location, $images);
        }

         if($request->hasFile('favicon')){
            $favicon = time().'.'.$request['favicon']->getClientOriginalExtension();
            $location = public_path('images/company/favicon');
            $request['favicon']->move($location, $favicon);
        }

        $company->name = $request['name'];
        $company->email = $request['email'];
        $company->phone = $request['phone'];
        $company->logo = $images;
        $company->favicon = $favicon ;
        $company->address = $request['address'];
        $company->facebook = $request['facebook'];
        $company->twitter = $request['twitter'];
        $company->youtube = $request['youtube'];
        $company->instagram = $request['instagram'];
        $company->tiktok = $request['tiktok'];
        $company->whatsapp = $request['whatsapp'];
        $company->status = $request['status'];
        $company->save();

        return back(); 
    }

  
}
