<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\User;
use App\Models\Branch;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShipmentController extends Controller
{
    public function index()
    {
        return view('shipment.index', [
            'title' => 'Manajemen Pengiriman',
            'shipments' => Shipment::with(['sender', 'receiver', 'originBranch', 'service'])->latest()->get(),
        ]);
    }

    public function create()
    {
        return view('shipment.create', [
            'title' => 'Tambah Pengiriman Baru',
            'users' => User::all(),
            'branches' => Branch::all(),
            'services' => Service::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'sender_id' => 'required|exists:users,id',
            'receiver_id' => 'required|exists:users,id',
            'origin_branch_id' => 'required|exists:branches,id',
            'service_id' => 'required|exists:services,id',
            'weight_kg' => 'required|numeric|min:0.1',
        ]);

        $service = Service::findOrFail($validate['service_id']);
        $cost = $service->base_price + ($validate['weight_kg'] * ($service->base_price / 10));

        $validate['tracking_number'] = 'AWB-' . date('Ymd') . '-' . strtoupper(Str::random(4));
        $validate['total_cost'] = $cost;
        $validate['current_status'] = 'Pending';

        DB::beginTransaction();

        try {
            Shipment::create($validate);
            DB::commit();
            return to_route('shipment.index')->withSuccess('Pengiriman berhasil dibuat');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('shipment.create')->withError('Gagal membuat pengiriman: ' . $e->getMessage());
        }
    }

    public function show(Shipment $shipment)
    {
        $shipment->load(['sender', 'receiver', 'originBranch', 'service']);
        return view('shipment.show', [
            'title' => 'Detail Pengiriman',
            'shipment' => $shipment,
        ]);
    }

    public function edit(Shipment $shipment)
    {
        return view('shipment.edit', [
            'title' => 'Edit Status Pengiriman',
            'shipment' => $shipment,
        ]);
    }

    public function update(Request $request, Shipment $shipment)
    {
        $validate = $request->validate([
            'current_status' => 'required|in:Pending,Processing,In Transit,Delivered,Cancelled',
        ]);

        DB::beginTransaction();

        try {
            $shipment->update($validate);
            DB::commit();
            return to_route('shipment.index')->withSuccess('Status pengiriman berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('shipment.edit', $shipment)->withError('Gagal memperbarui status: ' . $e->getMessage());
        }
    }

    public function destroy(Shipment $shipment)
    {
        DB::beginTransaction();
        try {
            $shipment->delete();
            DB::commit();
            return to_route('shipment.index')->withSuccess('Pengiriman berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('shipment.index')->withError('Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
