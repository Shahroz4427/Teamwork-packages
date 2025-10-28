<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\SubService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $recordsPerPage = $request->input('records', 10);
        $sortOrder = $request->input('sort', 'desc');
        $services = Service::orderBy('id', $sortOrder)
            ->paginate($recordsPerPage);

        return view('admin.services.index')->with(compact('services', 'sortOrder'));
    }

    public function create(Request $request)
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'banner' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'main_heading' => 'required|string|max:255',
            'main_content' => 'required|string|max:1200',
            'home_page_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'home_page_image_hover_text' => 'required|string|max:350',
            'sub_services' => 'required|array|min:1',
            'sub_services.*.name' => 'required|string|max:255',
            'sub_services.*.text_on_hover' => 'required|string',
            'sub_services.*.image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'sub_services.required' => 'At least one sub service is required.',
            'sub_services.*.name.required' => 'Each sub service must have a name.',
            'sub_services.*.text_on_hover.required' => 'Each sub service must have a description.',
            'sub_services.*.image.required' => 'Each sub service must have an image.',
        ], [
            'name' => 'Service Name',
            'banner' => 'Banner Image',
            'main_heading' => 'Main Heading',
            'main_content' => 'Main Content',
            'home_page_image' => 'Home Page Image',
            'home_page_image_hover_text' => 'Home Page Hover Text',
            'sub_services.*.name' => 'Sub Service Name',
            'sub_services.*.text_on_hover' => 'Sub Service Hover Text',
            'sub_services.*.image' => 'Sub Service Image',
        ]);


        $bannerName = null;
        if ($request->hasFile('banner')) {
            $banner = $request->file('banner');
            $bannerName = uniqid() . '.' . $banner->getClientOriginalExtension();
            $banner->move(public_path('admin_panel/services/service'), $bannerName);
        }


        $homePageImageName = null;
        if ($request->hasFile('home_page_image')) {
            $homePageImage = $request->file('home_page_image');
            $homePageImageName = uniqid() . '.' . $homePageImage->getClientOriginalExtension();
            $homePageImage->move(public_path('admin_panel/services/service'), $homePageImageName);
        }


        $service = Service::create([
            'name' => $request->name,
            'banner' => $bannerName,
            'main_heading' => $request->main_heading,
            'main_content' => $request->main_content,
            'home_page_image' => $homePageImageName,
            'home_page_image_hover_text' => $request->home_page_image_hover_text,
        ]);

        $subServices = $request->input('sub_services', []);
        $subServiceFiles = $request->file('sub_services', []);

        foreach ($subServices as $index => $subServiceData) {
            $imageFile = $subServiceFiles[$index]['image'] ?? null;
            $subImageName = null;

            if ($imageFile) {
                $subImageName = uniqid() . '.' . $imageFile->getClientOriginalExtension();
                $imageFile->move(public_path('admin_panel/services/sub-service'), $subImageName);
            }

            SubService::create([
                'service_id' => $service->id,
                'name' => $subServiceData['name'],
                'text_on_hover' => $subServiceData['text_on_hover'],
                'image' => $subImageName,
            ]);
        }

        return redirect()->route('service.index')->with('success', 'Service and sub services created successfully.');
    }


    public function edit($id)
    {
        $service = Service::with('subServices')->findOrFail($id);
        return view('admin.services.edit', compact('service'));
    }


    public function update(Request $request, $id)
    {
        $baseRules = [
            'name' => 'required|string|max:255',
            'main_heading' => 'required|string|max:255',
            'main_content' => 'required|string|max:1200',
            'home_page_image_hover_text' => 'nullable|string',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'home_page_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'sub_services' => 'required|array|min:1',
        ];

        $subServices = $request->input('sub_services', []);
        foreach ($subServices as $index => $subService) {
            $baseRules["sub_services.$index.name"] = 'required|string|max:600';
            $baseRules["sub_services.$index.text_on_hover"] = 'nullable|string|max:600';

            if (empty($subService['id'])) {
                $baseRules["sub_services.$index.image"] = 'required|image|mimes:jpeg,png,jpg,webp|max:2048';
            } else {
                $baseRules["sub_services.$index.image"] = 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048';
            }
        }

        $customMessages = [
            'sub_services.required' => 'You must add at least one sub service.',
            'sub_services.*.name.required' => 'Each sub service must have a name.',
            'sub_services.*.image.required' => 'An image is required for each new sub service.',
        ];

        $request->validate($baseRules, $customMessages);

        $service = Service::with('subServices')->findOrFail($id);

        $serviceImagePath = 'admin_panel/services/service';
        $subServiceImagePath = 'admin_panel/services/sub-service';

        DB::transaction(function () use ($request, $service, $serviceImagePath, $subServiceImagePath) {
            if ($request->hasFile('banner')) {
                $service->banner = $this->handleImageUpload($request->file('banner'), $serviceImagePath);
            }

            if ($request->hasFile('home_page_image')) {
                $service->home_page_image = $this->handleImageUpload($request->file('home_page_image'), $serviceImagePath);
            }


            $service->fill([
                'name' => $request->name,
                'main_heading' => $request->main_heading,
                'main_content' => $request->main_content,
                'home_page_image_hover_text' => $request->filled('home_page_image_hover_text') ? $request->home_page_image_hover_text : '',
            ])->save();

            $submittedSubServices = $request->input('sub_services', []);
            $existingIds = [];

            foreach ($submittedSubServices as $index => $subData) {
                $subServiceId = $subData['id'] ?? null;

                $subDataToSave = [
                    'name' => $subData['name'],
                    'text_on_hover' => $subData['text_on_hover'] ?? '',
                ];

                if ($request->hasFile("sub_services.$index.image")) {
                    $image = $request->file("sub_services.$index.image");
                    $subDataToSave['image'] = $this->handleImageUpload($image, $subServiceImagePath);
                }

                if ($subServiceId) {
                    $existingSub = $service->subServices()->where('id', $subServiceId)->first();
                    if ($existingSub) {
                        $existingSub->update($subDataToSave);
                        $existingIds[] = $existingSub->id;
                    }
                } else {
                    $newSub = $service->subServices()->create($subDataToSave);
                    $existingIds[] = $newSub->id;
                }
            }

            $service->subServices()->whereNotIn('id', $existingIds)->delete();
        });

        return redirect()->route('service.index')->with('success', 'Service updated successfully.');
    }


    private function handleImageUpload($file, $directory)
    {
        $imageName = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path($directory), $imageName);
        return $imageName;
    }


    public function delete($id)
    {
        $service = Service::with('subServices')->findOrFail($id);

        if ($service->banner) {
            $bannerPath = public_path('admin_panel/services/service/' . $service->banner);
            if (File::exists($bannerPath)) {
                File::delete($bannerPath);
            }
        }

        if ($service->home_page_image) {
            $homeImagePath = public_path('admin_panel/services/service/' . $service->home_page_image);
            if (File::exists($homeImagePath)) {
                File::delete($homeImagePath);
            }
        }

        foreach ($service->subServices as $sub) {
            if ($sub->image) {
                $subImagePath = public_path('admin_panel/services/sub-service/' . $sub->image);
                if (File::exists($subImagePath)) {
                    File::delete($subImagePath);
                }
            }
            $sub->delete();
        }

        $service->delete();

        return redirect()->back()->with('success', 'Service and its sub-services deleted successfully.');
    }


}
