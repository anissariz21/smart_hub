<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CheckInResource;
use App\Models\Booking;
use App\Models\CheckIn;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CheckInController extends Controller
{
    // POST /api/bookings/{booking}/check-in
    public function store(Request $request, Booking $booking)
    {
        if ($booking->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Peminjaman belum disetujui.',
            ], 422);
        }

        if ($booking->checkIn) {
            return response()->json([
                'success' => false,
                'message' => 'Sudah melakukan check-in.',
            ], 409);
        }

        $checkIn = CheckIn::create([
            'booking_id'    => $booking->id,
            'user_id'       => $request->user()->id,
            'checked_in_at' => Carbon::now(),
            'status'        => 'checked_in',
            'notes'         => $request->notes,
        ]);

        // Kurangi available_qty peralatan
        $booking->equipment->decrement('available_qty');
        $booking->update(['status' => 'completed']);

        return (new CheckInResource($checkIn))
            ->additional(['success' => true, 'message' => 'Check-in berhasil.'])
            ->response()->setStatusCode(201);
    }

    // PATCH /api/check-ins/{checkIn}/checkout
    public function checkout(Request $request, CheckIn $checkIn)
    {
        if ($checkIn->status === 'checked_out') {
            return response()->json(['success' => false, 'message' => 'Sudah check-out.'], 409);
        }

        $checkIn->update([
            'checked_out_at' => Carbon::now(),
            'status'         => 'checked_out',
        ]);

        // Tambah kembali available_qty
        $checkIn->booking->equipment->increment('available_qty');

        return (new CheckInResource($checkIn))
            ->additional(['success' => true, 'message' => 'Check-out berhasil.']);
    }
}