<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function store(Request $request)
    {
        return Room::create($request->validate([
            'hotel_id' => 'required|exists:hotels,id',
            'room_number' => 'required',
            'price' => 'required|integer'
        ]));
    }
}

