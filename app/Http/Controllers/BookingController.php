<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Booking;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::orderBy('booking_time', 'asc')->paginate(5);
        return view('bookings', compact('bookings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'booking_time' => 'required|date',
            'pax' => 'required|integer|min:1',
            'order_details' => 'nullable|string',
            'total_amount' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        $validated['reference_code'] = 'TB-' . strtoupper(\Illuminate\Support\Str::random(6));
        
        while(Booking::where('reference_code', $validated['reference_code'])->exists()) {
            $validated['reference_code'] = 'TB-' . strtoupper(\Illuminate\Support\Str::random(6));
        }

        Booking::create($validated);

        return redirect()->back()->with('success', 'Booking added successfully!');
    }

    public function update(Request $request, Booking $booking)
    {
        $booking->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Booking status updated!');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->back()->with('success', 'Booking removed!');
    }
}
