<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PaymentHistoryApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $this->userFromToken($request);

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Token tidak valid.',
            ], 401);
        }

        $bookings = Booking::with('kamar')
            ->where('user_id', $user->id)
            ->latest()
            ->get()
            ->map(function ($booking) {
                return [
                    'id' => $booking->id,
                    'invoice' => $booking->invoice,
                    'kamar_id' => $booking->kamar_id,
                    'kamar' => $booking->kamar ? [
                        'id' => $booking->kamar->id,
                        'nama' => $booking->kamar->nama,
                        'lantai' => $booking->kamar->lantai,
                        'kamar_mandi' => $booking->kamar->kamar_mandi,
                    ] : null,
                    'tanggal_masuk' => $booking->tanggal_masuk,
                    'durasi' => (int) $booking->durasi,
                    'orang' => (int) $booking->orang,
                    'total_harga' => (int) $booking->total_harga,
                    'payment_fee' => (int) $booking->payment_fee,
                    'payment_total' => (int) $booking->payment_total,
                    'payment_gateway' => $booking->payment_gateway,
                    'payment_method_code' => $booking->payment_method_code,
                    'payment_method_name' => $booking->payment_method_name,
                    'payment_status' => $booking->payment_status,
                    'paid_at' => $booking->paid_at,
                    'created_at' => $booking->created_at
                        ? Carbon::parse($booking->created_at)->format('Y-m-d H:i:s')
                        : null,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $bookings,
        ]);
    }

    public function cancel(Request $request, $booking)
    {
        $user = $this->userFromToken($request);

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Token tidak valid.',
            ], 401);
        }

        $booking = Booking::where('id', $booking)
            ->where('user_id', $user->id)
            ->first();

        if (! $booking) {
            return response()->json([
                'success' => false,
                'message' => 'Invoice tidak ditemukan.',
            ], 404);
        }

        if ($booking->payment_status === 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'Invoice yang sudah dibayar tidak bisa dibatalkan.',
            ], 422);
        }

        if ($booking->payment_status === 'canceled') {
            return response()->json([
                'success' => false,
                'message' => 'Invoice ini sudah dibatalkan.',
            ], 422);
        }

        $booking->forceFill([
            'payment_status' => 'canceled',
            'payment_gateway' => null,
            'payment_method_code' => null,
            'payment_method_name' => null,
            'payment_fee' => 0,
            'payment_total' => $booking->total_harga,
            'payment_url' => null,
            'qr_string' => null,
            'transaction_id' => null,
            'reference_id' => null,
            'paid_at' => null,
        ])->save();

        return response()->json([
            'success' => true,
            'message' => 'Invoice berhasil dibatalkan.',
        ]);
    }

    private function userFromToken(Request $request): ?User
    {
        $header = $request->header('Authorization');

        if (! $header || ! str_starts_with($header, 'Bearer ')) {
            return null;
        }

        $plainToken = substr($header, 7);

        return User::where('api_token_hash', hash('sha256', $plainToken))->first();
    }
}