<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Support\SiteContent;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'vehiclesCount' => Vehicle::count(),
            'featuredCount' => Vehicle::where('featured', true)->count(),
            'galleryCount' => count(SiteContent::get('gallery', [])),
            'faqCount' => count(SiteContent::get('faq', [])),
            'testimonialsCount' => count(SiteContent::get('testimonials', [])),
            'appearance' => SiteContent::appearance(),
            'brand' => SiteContent::get('brand', []),
        ]);
    }
}
