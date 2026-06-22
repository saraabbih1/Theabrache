<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about() { return view('pages.about'); }
    public function contact() { return view('pages.contact'); }
    public function sendContact(Request $request)
    {
        $request->validate(['name' => ['required', 'max:100'], 'email' => ['required', 'email'], 'message' => ['required', 'max:2000']]);
        return back()->with('success', 'Thank you. We will get back to you shortly.');
    }
}
