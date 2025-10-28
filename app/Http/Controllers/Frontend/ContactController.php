<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Phone;
use App\Models\Banner;
use App\Models\ContactUs;
use App\Models\Email;
use App\Models\ManageContactPageContent;
use App\Models\ManageSeoForPage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $contactBannerImagePath = asset('assets/frontend/contact/images/banner.webp');
    
        $banner = Banner::where('page_name', 'contact')->first();
        if ($banner) {
            $contactBannerImagePath = asset('admin_panel/services/banner-images/' . $banner->banner_image);
        }
    
        $phoneNumber = Phone::first() ?? 'Default Phone Number';  
        $emailAddress = Email::first() ?? 'default@example.com';  
        $locationAddress = Location::first() ?? 'Default Location Address';  
        $contactContent=ManageContactPageContent::first();
        $seo = ManageSeoForPage::where('page', 'Contact')->first();
    
        return view('frontend.contact', compact('contactBannerImagePath', 'phoneNumber', 'emailAddress', 'locationAddress','contactContent','seo'));
    }
    

    public function store(Request $request)
    {
       
        $messages = [
            'name.required' => 'Please enter your full name.',
            'name.string' => 'Your name must be a valid text.',
            'name.max' => 'Your name cannot exceed 255 characters.',
    
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Enter a valid email address (e.g., example@domain.com).',
            'email.max' => 'Your email cannot exceed 255 characters.',
    
            'mobile.required' => 'Please provide your phone number.',
            'mobile.string' => 'Phone number must be a valid text.',
            'mobile.max' => 'Phone number should not exceed 20 characters.',
    
            'subject.required' => 'Please enter the subject of your message.',
            'subject.string' => 'The subject must be a valid text.',
            'subject.max' => 'The subject cannot exceed 255 characters.',
    
            'description.required' => 'Please provide details about your request.',
            'description.string' => 'Description must be valid text.',
        ];
    
       
        $attributes = [
            'name' => 'Full Name',
            'email' => 'Email Address',
            'mobile' => 'Phone Number',
            'subject' => 'Subject',
            'description' => 'Message',
        ];
    
       
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'mobile' => 'required|string|max:20',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
        ], $messages, $attributes);
    
   
        ContactUs::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'subject' => $request->subject,
            'description' => $request->description,
        ]);
    
   
        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }
    
}
