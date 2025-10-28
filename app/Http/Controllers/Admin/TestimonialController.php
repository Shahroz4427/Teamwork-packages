<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;
use Intervention\Image\Facades\Image;

class TestimonialController extends Controller
{
    public function index(Request $request)
    {   
        $recordsPerPage = $request->input('records', 10);
        $sortOrder = $request->input('sort', 'desc');
        $testimonials = Testimonial::orderBy('id', $sortOrder)
            ->paginate($recordsPerPage);
    
        return view('admin.testimonials.index', compact('testimonials', 'sortOrder', 'recordsPerPage'));
    }
    

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'message' => 'required|string',
            'rating' => 'required|string|max:5',
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);
    
        $data = $request->only(['name', 'designation', 'message', 'rating']);
    
        if ($request->hasFile('profile_picture')) {
            $image = $request->file('profile_picture');
            $filename = time() . '_' . $image->getClientOriginalName();
            $destinationPath = public_path('admin_panel/services/testimonial/');
            $resizedImage = Image::make($image)->fit(150, 150);
            $resizedImage->save($destinationPath . $filename);
    
            $data['profile_picture'] = 'admin_panel/services/testimonial/' . $filename;
        }
    
        Testimonial::create($data);
    
        return redirect()->route('testimonials.index')->with('success', 'Testimonial added successfully.');
    }
    

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'message' => 'required|string',
            'rating' => 'required|string|max:5',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
    
        $data = $request->only(['name', 'designation', 'message', 'rating']);
    
        if ($request->hasFile('profile_picture')) {
            $image = $request->file('profile_picture');
            $filename = time() . '_' . $image->getClientOriginalName();
            $destinationPath = public_path('admin_panel/services/testimonial/');
            $resizedImage = Image::make($image)->fit(150, 150);
            $resizedImage->save($destinationPath . $filename);
    
            $data['profile_picture'] = 'admin_panel/services/testimonial/' . $filename;
        }
    
        $testimonial->update($data);
    
        return redirect()->route('testimonials.index')->with('success', 'Testimonial updated successfully.');
    }
    

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        return redirect()->route('testimonials.index')->with('success', 'Testimonial deleted successfully.');
    }
}