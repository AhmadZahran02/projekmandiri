<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Room;

class HotelPageController extends Controller
{
    public function hotels()
    {
        $hotels = Hotel::all();
        return view('hotels.index', compact('hotels'));
    }

    public function rooms($hotelId)
    {
        $rooms = Room::where('hotel_id', $hotelId)->get();
        return view('rooms.index', compact('rooms'));
    }
}
