<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\ManageSeoForPage;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index($id)
{
    $service = Service::with('subServices')->findOrFail($id);
    $faqs = Faq::orderBy('id', 'desc')->get();


    $seo = ManageSeoForPage::where('page', $service->name)->first();

    return view('frontend.service', compact('service', 'faqs', 'seo'));
}
    
    
}