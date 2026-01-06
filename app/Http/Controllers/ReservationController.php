<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Reservation::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:18',
            'phone' => 'required|string|max:20',
            'hotel_data' => 'required|array', // Validate as array
            'hotel_data.hotel_id' => 'required|integer',
            'hotel_data.room_id' => 'required|integer',
            'hotel_data.checked_in' => 'required|date',
            'hotel_data.checked_out' => 'required|date|after:checked_in',
            'email' => 'required|email',
            'nid' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $reservation = Reservation::create($request->all());
        return response()->json($reservation, 201); // Create
    }


    /**
     * Display the specified resource.
     */
    public function show(Reservation $reservation) {
        return $reservation; // Read one
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reservation $reservation) {
        $validator = Validator::make($request->all(), [ /* Same rules as store */ ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $reservation->update($request->all());
        return $reservation; // Update
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reservation $reservation) {
        $reservation->delete();
        return response()->json(null, 204); // Delete
    }
}
