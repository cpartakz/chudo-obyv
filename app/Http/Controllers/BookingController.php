<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\Table;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $tables = Table::all();
        return view('booking.index', compact('tables'));
    }

    public function create($tableId)
    {
        $table = Table::findOrFail($tableId);
        return view('booking.create', compact('table'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'table_id' => 'required|exists:tables,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required',
        ]);

        Booking::create([
            'user_id' => Auth::id(),
            'table_id' => $request->table_id,
            'booking_date' => $request->booking_date,
            'booking_time' => $request->booking_time,
            'status' => 'active',
        ]);

        return redirect('/my-bookings')->with('success', 'Столик успешно забронирован!');
    }

    public function myBookings()
    {
        $bookings = Booking::where('user_id', Auth::id())->with('table')->latest()->get();
        return view('booking.my', compact('bookings'));
    }

    public function cancel($id)
    {
        $booking = Booking::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $booking->update(['status' => 'cancelled']);
        return redirect()->back()->with('success', 'Бронь отменена');
    }
}