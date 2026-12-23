<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AppearanceController extends Controller
{
    public function edit(): View
    {
        return view('admin.appearance', [
            'appearance' => SiteContent::appearance(),
            'fonts' => SiteContent::AVAILABLE_FONTS,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $fontKeys = array_keys(SiteContent::AVAILABLE_FONTS);

        $validated = $request->validate([
            'primary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'primary_hover_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'display_font' => ['required', Rule::in($fontKeys)],
            'body_font' => ['required', Rule::in($fontKeys)],
            'default_theme' => ['required', Rule::in(['system', 'light', 'dark'])],
        ]);

        SiteContent::set('appearance', $validated);

        return back()->with('success', 'Pengaturan warna tema dan font berhasil disimpan.');
    }
}
