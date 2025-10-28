<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\GlobalTag;
use App\Models\Location;
use App\Models\ManagePercentageUnit;
use App\Models\Phone;
use App\Models\Banner;
use App\Models\Service;
use App\Models\Email;
use App\Models\ManageHomePageContent;
use App\Models\ManageSeoForPage;
use App\Models\Testimonial;
use App\Models\TrustedBrand;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $homeBannerImagePath = asset('assets/frontend/home/images/banner.webp');

        $banner = Banner::where('page_name', 'home')->first();

        if ($banner) {
            $homeBannerImagePath = asset('admin_panel/services/banner-images/' . $banner->banner_image);
        }

        $services = Service::all();
        $phoneNumber = Phone::first();
        $emailAddress = Email::first();
        $locationAddress = Location::first();
        $homeContent=ManageHomePageContent::first();
        $brands=TrustedBrand::all();
        $testimonials=Testimonial::all();
        $unit=ManagePercentageUnit::first();
        $tags = GlobalTag::all();
        $seo = ManageSeoForPage::where('page', 'Home')->first();

        return view('frontend.home', compact('homeBannerImagePath', 'phoneNumber', 'emailAddress', 'locationAddress', 'services','homeContent','brands','testimonials','unit','tags','seo'));
    }

}
