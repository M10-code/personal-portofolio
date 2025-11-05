<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contact = Contact::all();
        return view('backend.inquiry.index', compact('contact'));
       
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('frontend.welcome');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

         $validated = $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'required|email|max:255',
        'subject' => 'required|string|max:255',
        'message' => 'required|string|min:10',
    ]);

        $contact = new Contact();
        $contact->name = $request['name'];
        $contact->email = $request['email'];
        $contact->subject = $request['subject'];
        $contact->message = $request['message'];
        $contact->save();

            return back()->with('success', 'Your message has been sent successfully!');

    }

  

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
        $contact = Contact::findOrfail($id);
        $contact->delete();

        return redirect()->route('contact.index')->with('success','Contact delete Successfully');

    }
}
