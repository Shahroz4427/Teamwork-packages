<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Location;

class LocationController extends Controller
{

    public function manageLocation()
    {
        $data = Location::latest()->first();
        return view('admin.location.index')->with(compact('data'));
    }

    public function updateLocation(Request $request)
    {
        $request->validate([
            'location' => 'required|string|max:100',
            'hours_of_operations' => 'required|string|max:100',
            'map_embed_html' => 'nullable|string',
        ]);

        $updateLocation = Location::findOrFail($request->location_id);
        $updateLocation->location = $request->location;
        $updateLocation->hours_of_operations = $request->hours_of_operations;
        $updateLocation->map_embed_html = $request->map_embed_html; // Save the new field
        $updateLocation->update();

        return redirect()->route('manage.location')->with('success', 'Location updated successfully!');
    }




}
