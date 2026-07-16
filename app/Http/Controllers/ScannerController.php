<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;

class ScannerController extends Controller
{
    public function index()
    {
        return view('scanner.index', [
            'title' => 'Barcode Scanner (Mass Update)'
        ]);
    }

    public function process(Request $request)
    {
        $validate = $request->validate([
            'tracking_numbers' => 'required|string',
            'status' => 'required|string'
        ]);

        $trackingNumbers = array_map('trim', explode(',', $validate['tracking_numbers']));
        
        $shipments = Shipment::whereIn('tracking_number', $trackingNumbers)->get();
        $updatedCount = 0;

        foreach ($shipments as $shipment) {
            $shipment->update(['current_status' => $validate['status']]);
            $shipment->trackingHistories()->create([
                'status' => $validate['status'],
                'location' => 'Pusat Sortir Utama',
                'recorded_at' => now(),
                'updated_by' => auth()->id()
            ]);

            // Dispatch event
            event(new \App\Events\TrackingUpdated($shipment, $validate['status'], 'Pusat Sortir Utama'));

            $updatedCount++;
        }

        return response()->json([
            'success' => true,
            'message' => "$updatedCount resi berhasil diupdate menjadi " . $validate['status']
        ]);
    }
}
