<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\ManageCareerPageContent;
use App\Models\ManageSeoForPage;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function index()
    {
        $careersBannerImagePath = asset('assets/frontend/careers/images/banner.webp');

        $banner = Banner::where('page_name', 'careers')->first();
        if ($banner) {
            $careersBannerImagePath = asset('admin_panel/services/banner-images/' . $banner->banner_image);
        }

        $careerContent = ManageCareerPageContent::first();
        $seo = ManageSeoForPage::where('page', 'Career')->first();

        return view('frontend.career', compact('careersBannerImagePath','careerContent','seo'));
    }
}
