<?php

namespace App\Http\Controllers;

use App\Support\SiteContent;
use App\Support\VehicleCatalog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'category', 'service', 'sort']);

        return view('pages.fleet', [
            'vehicles' => VehicleCatalog::filter($filters),
            'allVehicles' => VehicleCatalog::all(),
            'categories' => VehicleCatalog::categories(),
            'services' => SiteContent::get('services'),
            'filters' => [
                'q' => (string) ($filters['q'] ?? ''),
                'category' => (string) ($filters['category'] ?? 'all'),
                'service' => (string) ($filters['service'] ?? 'all'),
                'sort' => (string) ($filters['sort'] ?? 'name-asc'),
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $vehicle = VehicleCatalog::findBySlug($slug);

        if ($vehicle === null) {
            abort(404);
        }

        return view('pages.vehicle-detail', [
            'vehicle' => $vehicle,
            'relatedVehicles' => VehicleCatalog::related($vehicle, 3),
        ]);
    }
}
