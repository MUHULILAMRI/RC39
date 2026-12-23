<?php

namespace App\Http\Controllers;

use App\Support\SiteContent;
use App\Support\VehicleCatalog;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('pages.home', [
            'featuredVehicles' => VehicleCatalog::featured(3),
            'services' => SiteContent::get('services'),
            'whyChooseUs' => SiteContent::get('why_choose_us'),
            'gallery' => SiteContent::get('gallery'),
            'testimonials' => SiteContent::get('testimonials'),
            'faqs' => SiteContent::get('faq'),
        ]);
    }
}
