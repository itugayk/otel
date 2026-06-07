<?php

namespace App\Http\Controllers;

use App\Models\GalleryImage;

class GalleryController extends Controller
{
    public function index()
    {
        $images = GalleryImage::published()->orderBy('sort_order')->get();
        $categories = $images->pluck('category')->unique()->values();

        return view('pages.gallery', compact('images', 'categories'));
    }
}
