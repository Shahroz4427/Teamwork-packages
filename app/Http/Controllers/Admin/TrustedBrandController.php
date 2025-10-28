<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TrustedBrand;
use Intervention\Image\Facades\Image;

class TrustedBrandController extends Controller
{
    public function index(Request $request)
    {
        $sortOrder = $request->input('sort', 'desc');
        $recordsPerPage = $request->input('records', 10);

        $brands = TrustedBrand::orderBy('id', $sortOrder)->paginate($recordsPerPage);

        return view('admin.brands.index', compact('brands', 'sortOrder'));
    }


    public function create()
    {
        return view('admin.brands.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $image = $request->file('image');
        $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

        $destinationPath = public_path('admin_panel/services/brands');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $resizedImage = Image::make($image)->resize(300, 195, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        $canvas = Image::canvas(300, 195, [0, 0, 0, 0]);

        $canvas->insert($resizedImage, 'center');

        $canvas->save($destinationPath . '/' . pathinfo($imageName, PATHINFO_FILENAME) . '.png');

        $imageName = pathinfo($imageName, PATHINFO_FILENAME) . '.png';

        TrustedBrand::create([
            'name' => $request->name,
            'image' => 'admin_panel/services/brands/' . $imageName,
        ]);

        return redirect()->route('brands.index')->with('success', 'Brand created successfully.');
    }


    public function edit(TrustedBrand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

    public function update(Request $request, TrustedBrand $brand)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = ['name' => $request->name];

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.png';

            $destinationPath = public_path('admin_panel/services/brands');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $resizedImage = Image::make($image)->resize(300, 195, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            $canvas = Image::canvas(300, 195, [0, 0, 0, 0]);
            $canvas->insert($resizedImage, 'center');

            $canvas->save($destinationPath . '/' . $imageName);

            $data['image'] = 'admin_panel/services/brands/' . $imageName;
        }

        $brand->update($data);

        return redirect()->route('brands.index')->with('success', 'Brand updated successfully.');
    }

    public function destroy(TrustedBrand $brands)
    {
        $brands->delete();
        return redirect()->route('brands.index')->with('success', 'Brand deleted successfully.');
    }
}
