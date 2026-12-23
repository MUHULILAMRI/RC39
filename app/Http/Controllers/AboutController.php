<?php

namespace App\Http\Controllers;

use App\Support\SiteContent;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        return view('pages.about', [
            'about' => SiteContent::get('about'),
            'whyChooseUs' => SiteContent::get('why_choose_us'),
            'gallery' => array_slice(SiteContent::get('gallery'), 0, 3),
        ]);
    }
}
