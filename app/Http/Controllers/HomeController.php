<?php

namespace App\Http\Controllers;

use App\Models\Amenity;
use App\Models\GalleryImage;
use App\Models\RoomType;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $rooms = RoomType::active()
            ->orderByDesc('featured')
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        $amenities = Amenity::active()
            ->orderByDesc('featured')
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        $testimonials = Testimonial::published()->orderBy('sort_order')->take(3)->get();

        $gallery = GalleryImage::published()->orderBy('sort_order')->take(6)->get();

        return view('pages.home', compact('rooms', 'amenities', 'testimonials', 'gallery'));
    }
}
