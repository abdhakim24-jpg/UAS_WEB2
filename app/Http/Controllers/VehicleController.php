<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VehicleController extends Controller
{
    public function index()
    {
        return view('vehicle.index', [
            'title' => 'Daftar Kendaraan',
            'vehicles' => Vehicle::latest()->get(),
        ]);
    }

    public function create()
    {
        return view('vehicle.create', [
            'title' => 'Tambah Kendaraan',
        ]);
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'plate_number' => 'required|unique:vehicles,plate_number',
            'vehicle_type' => 'required|in:Motor,Mobil,Truk',
            'max_capacity_kg' => 'required|numeric|min:1',
        ], [
            'plate_number.required' => 'Plat Nomor wajib diisi',
            'plate_number.unique' => 'Plat Nomor sudah terdaftar',
            'vehicle_type.required' => 'Tipe Kendaraan wajib diisi',
            'vehicle_type.in' => 'Tipe Kendaraan tidak valid',
            'max_capacity_kg.required' => 'Kapasitas wajib diisi',
            'max_capacity_kg.numeric' => 'Kapasitas harus berupa angka',
        ]);

        DB::beginTransaction();

        try {
            Vehicle::create($validate);
            DB::commit();
            return to_route('vehicle.index')->withSuccess('Data kendaraan berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('vehicle.create')->withError('Gagal menambahkan data: ' . $e->getMessage());
        }
    }

    public function show(Vehicle $vehicle)
    {
        return view('vehicle.show', [
            'title' => 'Detail Kendaraan',
            'vehicle' => $vehicle,
        ]);
    }

    public function edit(Vehicle $vehicle)
    {
        return view('vehicle.edit', [
            'title' => 'Edit Kendaraan',
            'vehicle' => $vehicle,
        ]);
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validate = $request->validate([
            'plate_number' => 'required|unique:vehicles,plate_number,' . $vehicle->id,
            'vehicle_type' => 'required|in:Motor,Mobil,Truk',
            'max_capacity_kg' => 'required|numeric|min:1',
        ], [
            'plate_number.required' => 'Plat Nomor wajib diisi',
            'plate_number.unique' => 'Plat Nomor sudah terdaftar',
            'vehicle_type.required' => 'Tipe Kendaraan wajib diisi',
            'vehicle_type.in' => 'Tipe Kendaraan tidak valid',
            'max_capacity_kg.required' => 'Kapasitas wajib diisi',
            'max_capacity_kg.numeric' => 'Kapasitas harus berupa angka',
        ]);

        DB::beginTransaction();

        try {
            $vehicle->update($validate);
            DB::commit();
            return to_route('vehicle.index')->withSuccess('Data kendaraan berhasil diubah');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('vehicle.edit', $vehicle)->withError('Gagal mengubah data: ' . $e->getMessage());
        }
    }

    public function destroy(Vehicle $vehicle)
    {
        DB::beginTransaction();
        try {
            $vehicle->delete();
            DB::commit();
            return to_route('vehicle.index')->withSuccess('Data kendaraan berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('vehicle.index')->withError('Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
