<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;

class BannerController extends Controller
{
    public function index(){
        $bannerImages = Banner::get();
        return view('admin.bannerImage.index')->with(compact('bannerImages'));
    }

    public function create(){
        return view('admin.bannerImage.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'page_name' => 'required|string',
            'banner_image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',

        ]);

        $file = $request->file('banner_image');
        $publicPath = public_path('admin_panel/services/banner-images');
        $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($publicPath, $fileName);

        $bannerImage = new Banner();
        $bannerImage->page_name = $request->input('page_name');
        $bannerImage->banner_image = $fileName;
        $bannerImage->save();

        return redirect()->route('banner.index')->with('success', 'Banner created successfully');
    }

    public function edit($id){
        $bannerImage = Banner::where('id', $id)->first();
        return view('admin.bannerImage.edit')->with(compact('bannerImage'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'page_name' => 'required|string',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $bannerImage = Banner::findOrFail($request->banner_id);
        $bannerImage->page_name = $request->input('page_name');


        if ($request->hasFile('banner_image')) {
            $file = $request->file('banner_image');
            $extension = $file->getClientOriginalExtension();
            $publicPath = public_path('admin_panel/services/banner-images');

            // Remove the old image, if it exists
            if ($bannerImage->banner_image) {
                $oldImagePath = $publicPath . '/' . $bannerImage->banner_image;
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $fileName = uniqid() . '.' . $extension;
            $file->move($publicPath, $fileName);
            $bannerImage->banner_image = $fileName;
        }

        $bannerImage->update();

        return redirect()->route('banner.index')->with('success', 'Banner updated successfully');
    }

    public function delete(Request $request)
    {
        $banner = Banner::find($request->delete_id);

        if ($banner) {
            if ($banner->banner_image) {
                $publicPath = public_path('admin_panel/services/banner-images');
                $imagePath = $publicPath . '/' . $banner->banner_image;

                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }

            $banner->delete();
        }

        return redirect()->back()->with('success', 'Banner deleted successfully');
    }
}
