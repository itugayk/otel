<?php

namespace App\Http\Controllers;

use App\Models\RoomType;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = RoomType::active()
            ->orderBy('sort_order')
            ->orderBy('base_price')
            ->get();

        return view('pages.rooms.index', compact('rooms'));
    }

    public function show(RoomType $room)
    {
        abort_unless($room->is_active, 404);

        $others = RoomType::active()
            ->whereKeyNot($room->id)
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return view('pages.rooms.show', compact('room', 'others'));
    }
}
