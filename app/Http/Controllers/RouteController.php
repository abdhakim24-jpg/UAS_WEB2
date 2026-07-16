<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RouteController extends Controller
{
    public function index()
    {
        // For kurir: get shipments that are 'In Transit'
        // For dummy purpose, let's get any shipment that's In Transit or Processing
        
        $shipments = Shipment::with('receiverAddressBook')
            ->whereIn('current_status', ['Processing', 'In Transit'])
            ->get();
            
        // filter shipments that have valid coordinates
        $shipments = $shipments->filter(function ($shipment) {
            return $shipment->receiverAddressBook && 
                   $shipment->receiverAddressBook->latitude != null && 
                   $shipment->receiverAddressBook->longitude != null;
        })->values();

        return view('route.index', [
            'title' => 'Peta Rute Kurir',
            'shipments' => $shipments,
        ]);
    }
}
