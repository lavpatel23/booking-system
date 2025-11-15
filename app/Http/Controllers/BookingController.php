<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function create()
    {
        return view('dashboard');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:150',
            'customer_email' => 'required|email|max:150',
            'booking_date' => 'required|date',
            'booking_type' => ['required', Rule::in(['full_day', 'half_day', 'custom'])],
            'booking_slot' => 'nullable|in:first_half,second_half',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
        ]);

        $bookingDate = Carbon::parse($request->input('booking_date'))->toDateString();

        if ($request->booking_type === 'full_day') {
            $newStart = '00:00:00';
            $newEnd = '23:59:59';
        } elseif ($request->booking_type === 'half_day') {
            if ($request->booking_slot === 'first_half') {
                $newStart = '00:00:00';
                $newEnd = '12:00:00';
            } else {
                $newStart = '12:00:00';
                $newEnd = '23:59:59';
            }
        } else {
            $newStart = Carbon::createFromFormat('H:i', $request->start_time)->format('H:i:s');
            $newEnd = Carbon::createFromFormat('H:i', $request->end_time)->format('H:i:s');
        }

        $overlap = DB::transaction(function () use ($bookingDate, $newStart, $newEnd) {
            return Booking::where('booking_date', $bookingDate)
                ->where(function ($q) use ($newStart, $newEnd) {
                    $q->where(function ($sub) use ($newStart, $newEnd) {
                        $sub->where('start_time', '<', $newEnd)
                            ->where('end_time', '>', $newStart);
                    });
                })
                ->lockForUpdate()
                ->exists();
        });

        if ($overlap) {
            return back()
                ->withInput()
                ->withErrors(['booking_overlap' => 'Selected booking time overlaps with an existing booking.']);
        }

        Booking::create([
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'booking_date' => $bookingDate,
            'booking_type' => $request->booking_type,
            'booking_slot' => $request->booking_type === 'half_day' ? $request->booking_slot : null,
            'start_time' => $newStart,
            'end_time' => $newEnd,
        ]);

        return redirect()->route('bookings.create')->with('success', 'Booking created successfully.');
    }
}
