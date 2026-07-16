<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shipment;

class TrackingController extends Controller
{
    public function index(Request $request)
    {
        $tracking_number = $request->input('resi');
        $shipment = null;

        if ($tracking_number) {
            $shipment = Shipment::with(['trackingHistories' => function ($query) {
                $query->orderBy('recorded_at', 'desc');
            }, 'sender', 'receiver', 'originBranch', 'service'])
            ->where('tracking_number', $tracking_number)
            ->first();
        }

        return view('track.index', [
            'title' => 'Cek Resi (Tracking)',
            'shipment' => $shipment,
            'tracking_number' => $tracking_number
        ]);
    }
}
