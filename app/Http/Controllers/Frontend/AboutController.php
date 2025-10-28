<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\GlobalTag;
use App\Models\ManageAboutPageContent;
use App\Models\ManagePercentageUnit;
use App\Models\ManageSeoForPage;
use App\Models\Testimonial;
use App\Models\TrustedBrand;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $aboutBannerImagePath = asset('assets/frontend/about/images/banner.webp');

        $banner = Banner::where('page_name', 'about')->first();
        if ($banner) {
            $aboutBannerImagePath = asset('admin_panel/services/banner-images/' . $banner->banner_image);
        }

        $aboutContent = ManageAboutPageContent::first();

        $brands = TrustedBrand::all();
        $testimonials = Testimonial::all();
        $tags = GlobalTag::all();
        $unit=ManagePercentageUnit::first();
        $seo = ManageSeoForPage::where('page', 'About')->first();

        return view('frontend.about', compact('aboutBannerImagePath', 'aboutContent', 'brands', 'testimonials','tags','unit','seo'));
    }
}
