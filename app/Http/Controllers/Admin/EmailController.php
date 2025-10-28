<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Email;

class EmailController extends Controller
{
    public function edit(){
        $websiteEmail = Email::first();
        return view('admin.email.edit')->with(compact('websiteEmail'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'website-email' => 'required|email|unique:emails,email,' . request()->input('website-email'),
        ], [
            'website-email.required' => 'The email field is required.',
            'website-email.email' => 'Please enter a valid email address.',
            'website-email.unique' => 'This email is already in use. Please enter a different email.',
        ], [
            'website-email' => 'Email',
        ]);
    
        $websiteEmail = Email::findOrFail($request->email);
        $websiteEmail->email = $request->input('website-email');
        $websiteEmail->save();
    
        return redirect()->back()->with('success', 'Website email updated successfully!');
    }
}
