<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {

        $data = $request->validate([
            'name' => 'required|string|regex:/^[a-zA-Z\s]+$/|min:5|max:20',
            'email' => 'required|email',
            'topic' => 'required',
            'message' => 'required|max:50',
        ]);

        // return dd($request);
        // return $request->all();
        // return "Form submit successfully";
        return view('pages.contact_info', compact('data'));
    }
}
