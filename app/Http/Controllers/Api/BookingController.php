<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Equipment;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::with(['user', 'equipment', 'checkIn'])
            ->when($request->user()->role !== 'admin', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->latest()
            ->paginate(15);

        return BookingResource::collection($bookings)
            ->additional(['success' => true]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'equipment_id' => 'required|exists:equipment,id',
            'start_time'   => 'required|date|after:now',
            'end_time'     => 'required|date|after:start_time',
            'notes'        => 'nullable|string',
        ]);

        $equipment = Equipment::findOrFail($data['equipment_id']);

        if (!$equipment->isAvailable()) {
            return response()->json([
                'success' => false,
                'message' => 'Peralatan tidak tersedia.',
            ], 422);
        }

        $booking = Booking::create([
            ...$data,
            'user_id' => $request->user()->id,
            'status'  => 'pending',
        ]);

        return (new BookingResource($booking->load(['user', 'equipment'])))
            ->additional(['success' => true, 'message' => 'Peminjaman berhasil dibuat.'])
            ->response()->setStatusCode(201);
    }

    public function show(Booking $booking)
    {
        return (new BookingResource($booking->load(['user', 'equipment', 'checkIn'])))
            ->additional(['success' => true]);
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status' => 'required|in:approved,rejected,cancelled',
            'notes'  => 'nullable|string',
        ]);

        $booking->update($data);

        return (new BookingResource($booking->load(['user', 'equipment'])))
            ->additional(['success' => true, 'message' => 'Status peminjaman diperbarui.']);
    }

    public function destroy(Booking $booking)
    {
        if ($booking->status === 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'Peminjaman yang sudah selesai tidak bisa dihapus.',
            ], 422);
        }

        $booking->delete();

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman berhasil dihapus.',
        ]);
    }
}