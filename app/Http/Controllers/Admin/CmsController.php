<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ManageHomePageContent;
use App\Models\ManageAboutPageContent;
use App\Models\ManageCareerPageContent;
use App\Models\ManageContactPageContent;
use App\Models\ManageServicePageContent;
use App\Models\Service;

class CmsController extends Controller
{
        public function editHomePage()
        {
            $manageHomePageContent= ManageHomePageContent::get();
            return view('admin.cms.home',compact('manageHomePageContent'));
        }


        public function updateHomePage(Request $request)
        {
            $validated = $request->validate([
                'id' => 'required|exists:manage_home_page_contents,id',
                'banner_section_heading' => 'required|string|max:255',
                'banner_section_content' => 'required|string|max:350',
                'quality_percentage_unit' => 'nullable|integer|min:0|max:100',
                'sustainable_percentage_unit' => 'nullable|integer|min:0|max:100',
                'design_percentage_unit' => 'nullable|integer|min:0|max:100',
                'about_us_section_heading' => 'required|string|max:255',
                'about_us_section_content' => 'required|string|max:1000',
                'why_us_section_heading' => 'required|string|max:255',
                'why_us_section_content' => 'required|string|max:350',
                'our_service_section_heading' => 'required|string|max:255',
                'our_service_section_content' => 'required|string|max:1200',
                'banner_side_square_image' => 'nullable|image|mimes:jpeg,png,jpg,webp',
                'about_us_section_image' => 'nullable|image|mimes:jpeg,png,jpg,webp',
                'why_us_section_image' => 'nullable|image|mimes:jpeg,png,jpg,webp',
            ]);

            $content = ManageHomePageContent::findOrFail($request->id);


            $uploadPath = 'admin_panel/services/home_cms';

            if ($request->hasFile('banner_side_square_image')) {
                $image = $request->file('banner_side_square_image');
                $filename = 'banner_' . time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path($uploadPath), $filename);
                $content->banner_side_square_image = $uploadPath . '/' . $filename;
            }

            if ($request->hasFile('about_us_section_image')) {
                $image = $request->file('about_us_section_image');
                $filename = 'about_us_' . time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path($uploadPath), $filename);
                $content->about_us_section_image = $uploadPath . '/' . $filename;
            }

            if ($request->hasFile('why_us_section_image')) {
                $image = $request->file('why_us_section_image');
                $filename = 'why_us_' . time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path($uploadPath), $filename);
                $content->why_us_section_image = $uploadPath . '/' . $filename;
            }

            $content->update([
                'banner_section_heading' => $request->banner_section_heading,
                'banner_section_content' => $request->banner_section_content,
                'about_us_section_heading' => $request->about_us_section_heading,
                'about_us_section_content' => $request->about_us_section_content,
                'why_us_section_heading' => $request->why_us_section_heading,
                'why_us_section_content' => $request->why_us_section_content,
                'our_service_section_heading' => $request->our_service_section_heading,
                'our_service_section_content' => $request->our_service_section_content,
            ]);

            return back()->with('success', 'Home page updated successfully.');
        }

        public function editAboutPage()
        {
            $manageAboutPageContent = ManageAboutPageContent::get(); // Assuming one row
            return view('admin.cms.about', compact('manageAboutPageContent'));
        }


        public function updateAboutPage(Request $request)
        {
            $request->validate([
                'our_story_section_heading' => 'required|string|max:255',
                'our_story_section_content' => 'required|string|max:850',
                'what_we_do_section_heading' => 'required|string|max:255',
                'what_we_do_section_content' => 'required|string|max:1150',
                'what_we_do_section_quality_percentage' => 'nullable|integer|min:0|max:100',
                'what_we_do_section_sustainable_percentage' => 'nullable|integer|min:0|max:100',
                'what_we_do_section_design_percentage' => 'nullable|integer|min:0|max:100',
                'why_us_section_heading' => 'required|string|max:255',
                'why_us_section_content' => 'required|string|max:1150',
            ]);

            $content = ManageAboutPageContent::findOrFail($request->id);
            $folderPath = 'admin_panel/services/about_cms';

            $updatableFields = [
                'our_story_section_heading',
                'our_story_section_content',
                'what_we_do_section_heading',
                'what_we_do_section_content',
                'why_us_section_heading',
                'why_us_section_content',
            ];

            foreach ($updatableFields as $field) {
                $content->$field = $request->$field;
            }

            $imageFields = [
                'our_story_section_square_image',
                'our_story_section_rectangular_image',
                'what_we_do_section_image',
                'why_us_section_image',
            ];

            foreach ($imageFields as $field) {
                if ($request->hasFile($field)) {
                    $imageName = time() . '_' . $field . '.' . $request->file($field)->getClientOriginalExtension();
                    $request->file($field)->move(public_path($folderPath), $imageName);
                    $content->$field = $folderPath . '/' . $imageName;
                }
            }

            $content->save();

            return back()->with('success', 'About page updated successfully.');
        }


        public function editCareersPage()
        {
            $careerContent = ManageCareerPageContent::first();
            return view('admin.cms.career', compact('careerContent'));
        }

        public function updateCareersPage(Request $request)
        {
            $request->validate([
                'career_section_heading' => 'required|string|max:255',
                'career_section_content' => 'required|string|max:350',
                'work_with_us_heading' => 'required|string|max:255',
                'work_with_us_content' => 'required|string|max:780',
                'work_with_us_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
                'work_with_us_environment_percentage' => 'required|integer|min:0|max:100',
                'work_with_us_activities_percentage' => 'required|integer|min:0|max:100',
                'work_with_us_facilities_percentage' => 'required|integer|min:0|max:100',
            ]);

            $career = ManageCareerPageContent::findOrFail($request->id);

            $career->fill($request->except('work_with_us_image'));

            if ($request->hasFile('work_with_us_image')) {
                $image = $request->file('work_with_us_image');
                $filename = 'work_with_us_' . time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('admin_panel/services/carrer_cms'), $filename);
                $career->work_with_us_image= 'admin_panel/services/carrer_cms' . '/' . $filename;
            }

            $career->save();

            return back()->with('success', 'Career content updated successfully.');
        }

        public function editContactPage()
        {
           $contactContent = ManageContactPageContent::first();
           return view('admin.cms.contact', compact('contactContent'));
        }

        public function updateContactPage(Request $request)
        {
            $validated = $request->validate([
                'contact_us_section_heading' => 'required|string|max:255',
                'contact_us_section_content' => 'required|string|max:750',
                'contact_form_heading' => 'required|string|max:255',
                'contact_form_content' => 'required|string|max:750',
            ]);

            $contact = ManageContactPageContent::findOrFail($request->id);

            $contact->update($validated);

            return redirect()->back()->with('success', 'Contact content updated successfully!');
        }

        public function editServicePage(Service $service)
        {
            $serviceContent=$service->serviceContent;

            return view('admin.cms.service', compact('serviceContent','service'));
        }

        public function updateServicePage(Request $request, $serviceId)
        {
            $validated = $request->validate([
                'our_service_section_heading' => 'required|string|max:255',
                'our_service_section_content' => 'required|string|max:350',
                'parallax_section_heading' => 'required|string|max:255',
                'parallax_section_content' => 'required|string|max:350',
                'faq_section_heading' => 'required|string|max:255',
                'faq_section_content' => 'required|string|max:350',
                'faq_section_image' => 'nullable|image|max:2048',
            ]);

            if ($request->hasFile('faq_section_image')) {
                $image = $request->file('faq_section_image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('admin_panel/services/service_cms'), $imageName);
                $validated['faq_section_image'] = 'admin_panel/services/service_cms/' . $imageName;
            }

            $validated['service_id'] = $serviceId;

            ManageServicePageContent::updateOrCreate(
                ['service_id' => $serviceId],
                $validated
            );

            return redirect()->route('dashboard');
        }
}
