<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactUs;

class ContactUsController extends Controller
{
    public function index(Request $request){

        $recordsPerPage = $request->input('records', 10);
        $sortOrder = $request->input('sort', 'desc'); 

        $contactUs = ContactUs::orderBy('id', $sortOrder)
            ->paginate($recordsPerPage);
        return view('admin.contactUs.index')->with(compact('contactUs','sortOrder'));
    }


    public function delete(Request $request){

        $contactUs = ContactUs::find($request->delete_id)->delete();

        return redirect()->back();
    }
}
