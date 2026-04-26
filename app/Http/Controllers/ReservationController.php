<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['guest', 'room'])->get();
        $guests = Guest::all();
        $rooms  = Room::all();
        return view('reservations.index', compact('reservations', 'guests', 'rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'guest_id'  => 'required|exists:guests,id',
            'room_id'   => 'required|exists:rooms,id',
            'check_in'  => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'status'    => 'required|in:pending,confirmed,cancelled',
        ]);

        Reservation::create($request->only('guest_id', 'room_id', 'check_in', 'check_out', 'status'));

        return redirect()->route('reservations.index')->with('success', 'Reservation added successfully.');
    }

    public function update(Request $request, Reservation $reservation)
    {
        $request->validate([
            'guest_id'  => 'required|exists:guests,id',
            'room_id'   => 'required|exists:rooms,id',
            'check_in'  => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'status'    => 'required|in:pending,confirmed,cancelled',
        ]);

        $reservation->update($request->only('guest_id', 'room_id', 'check_in', 'check_out', 'status'));

        return redirect()->route('reservations.index')->with('success', 'Reservation updated successfully.');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();
        return redirect()->route('reservations.index')->with('success', 'Reservation deleted successfully.');
    }
}