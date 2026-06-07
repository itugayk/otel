<?php

namespace App\Http\Controllers;

use App\Models\Amenity;

class AmenityController extends Controller
{
    public function index()
    {
        $amenities = Amenity::active()
            ->orderByDesc('featured')
            ->orderBy('sort_order')
            ->get();

        return view('pages.amenities', compact('amenities'));
    }
}
