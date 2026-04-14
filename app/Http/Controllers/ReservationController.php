<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with('room')->get();
        return Inertia::render('Reservations/Index', ['reservations' => $reservations]);
    }

    public function create()
    {
        $rooms = Room::where('status', 'available')->get();
        return Inertia::render('Reservations/Create', ['rooms' => $rooms]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'guest_name' => 'required|string',
            'guest_email' => 'required|email',
            'check_in_date' => 'required|date|after:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'guests_count' => 'required|integer|min:1',
        ]);

        $room = Room::find($request->room_id);
        if (!$room->isAvailable($request->check_in_date, $request->check_out_date)) {
            return back()->withErrors(['room_id' => 'Room is not available for the selected dates.']);
        }

        $nights = Carbon::parse($request->check_in_date)->diffInDays(Carbon::parse($request->check_out_date));
        $totalPrice = $nights * $room->price_per_night;

        Reservation::create([
            'room_id' => $request->room_id,
            'guest_name' => $request->guest_name,
            'guest_email' => $request->guest_email,
            'check_in_date' => $request->check_in_date,
            'check_out_date' => $request->check_out_date,
            'guests_count' => $request->guests_count,
            'total_price' => $totalPrice,
        ]);

        return redirect()->route('reservations.index');
    }

    public function show(Reservation $reservation)
    {
        $reservation->load('room');
        return Inertia::render('Reservations/Show', ['reservation' => $reservation]);
    }

    public function checkIn(Reservation $reservation)
    {
        if ($reservation->status === 'confirmed') {
            $reservation->checkIn();
            $reservation->room->update(['status' => 'occupied']);
        }
        return redirect()->back();
    }

    public function checkOut(Reservation $reservation)
    {
        if ($reservation->status === 'checked_in') {
            $reservation->checkOut();
            $reservation->room->update(['status' => 'available']);
        }
        return redirect()->back();
    }
}
