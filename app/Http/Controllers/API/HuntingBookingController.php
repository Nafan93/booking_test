<?php

namespace App\Http\Controllers\API;

use App\Enums\HttpStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\StoreHuntingBookingRequest;
use App\Http\Resources\API\HuntingBookingResource;
use App\Models\HuntingBooking;

class HuntingBookingController extends Controller
{
    /**
     * Store a newly created booking.
     */
    public function store(StoreHuntingBookingRequest $request)
    {
        $booking = HuntingBooking::create($request->validated());
        $booking->load('guide');

        return response()->json([
            'message' => 'Бронирование успешно создано.',
            'data' => new HuntingBookingResource($booking)
        ], HttpStatus::CREATED);
    }
}