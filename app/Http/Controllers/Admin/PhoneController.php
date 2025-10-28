<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Email;
use Illuminate\Http\Request;
use App\Models\Phone;

class PhoneController extends Controller
{


    public function edit()
    {
        $phoneNo = Phone::first();
        $websiteEmail = Email::first();
        return view('admin.phoneNo.edit')->with(compact('phoneNo', 'websiteEmail'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|string',
            'email' => 'required|email|unique:emails,email,' . $request->input('email_id'),
        ]);

        // Update phone number
        $phoneNo = Phone::findOrFail($request->input('phone_id'));
        $phoneNo->update([
            'phone_number' => $request->input('phone_number'),
        ]);

        // Update email
        $websiteEmail = Email::where('id', $request->input('email_id'))->firstOrFail();
        $websiteEmail->update([
            'email' => $request->input('email'),
        ]);

        return redirect()->route('phone.edit')->with('success', 'Phone and Email updated successfully');
    }

}
