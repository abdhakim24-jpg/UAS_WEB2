<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TrackingHistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $shipments = \App\Models\Shipment::all();
        
        foreach ($shipments as $shipment) {
            $statuses = ['Pending', 'Processing', 'In Transit', 'Delivered'];
            $statusCount = rand(1, 3);
            if ($shipment->current_status == 'Cancelled') {
                $statusCount = 1;
                $statuses = ['Cancelled'];
            } elseif ($shipment->current_status == 'Delivered') {
                $statusCount = 4;
            }

            $date = \Carbon\Carbon::parse($shipment->created_at);
            
            for ($i = 0; $i < $statusCount; $i++) {
                $date->addHours(rand(1, 24));
                \App\Models\TrackingHistory::create([
                    'shipment_id' => $shipment->id,
                    'updated_by' => \App\Models\User::where('role', 'Admin')->first()->id ?? 1,
                    'status' => $statuses[$i],
                    'location' => 'Gudang Pusat / Cabang ' . rand(1, 10),
                    'proof_of_delivery' => $statuses[$i] == 'Delivered' ? 'Paket diterima oleh Ybs.' : null,
                    'recorded_at' => $date,
                ]);
            }
            // Update the shipment current status to match the last tracking history
            $shipment->update(['current_status' => $statuses[$statusCount - 1]]);
        }
    }
}
