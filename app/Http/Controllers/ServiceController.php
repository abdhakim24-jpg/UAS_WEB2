<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    public function index()
    {
        return view('service.index', [
            'title' => 'Daftar Layanan',
            'services' => Service::latest()->get(),
        ]);
    }

    public function create()
    {
        return view('service.create', [
            'title' => 'Tambah Layanan',
        ]);
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'service_name' => 'required',
            'base_price' => 'required|numeric|min:0',
            'estimated_days' => 'required|integer|min:1',
        ], [
            'service_name.required' => 'Nama Layanan wajib diisi',
            'base_price.required' => 'Harga Dasar wajib diisi',
            'base_price.numeric' => 'Harga Dasar harus berupa angka',
            'estimated_days.required' => 'Estimasi Hari wajib diisi',
            'estimated_days.integer' => 'Estimasi Hari harus berupa bilangan bulat',
        ]);

        DB::beginTransaction();

        try {
            Service::create($validate);
            DB::commit();
            return to_route('service.index')->withSuccess('Data layanan berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('service.create')->withError('Gagal menambahkan data: ' . $e->getMessage());
        }
    }

    public function show(Service $service)
    {
        return view('service.show', [
            'title' => 'Detail Layanan',
            'service' => $service,
        ]);
    }

    public function edit(Service $service)
    {
        return view('service.edit', [
            'title' => 'Edit Layanan',
            'service' => $service,
        ]);
    }

    public function update(Request $request, Service $service)
    {
        $validate = $request->validate([
            'service_name' => 'required',
            'base_price' => 'required|numeric|min:0',
            'estimated_days' => 'required|integer|min:1',
        ], [
            'service_name.required' => 'Nama Layanan wajib diisi',
            'base_price.required' => 'Harga Dasar wajib diisi',
            'base_price.numeric' => 'Harga Dasar harus berupa angka',
            'estimated_days.required' => 'Estimasi Hari wajib diisi',
            'estimated_days.integer' => 'Estimasi Hari harus berupa bilangan bulat',
        ]);

        DB::beginTransaction();

        try {
            $service->update($validate);
            DB::commit();
            return to_route('service.index')->withSuccess('Data layanan berhasil diubah');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('service.edit', $service)->withError('Gagal mengubah data: ' . $e->getMessage());
        }
    }

    public function destroy(Service $service)
    {
        DB::beginTransaction();
        try {
            $service->delete();
            DB::commit();
            return to_route('service.index')->withSuccess('Data layanan berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('service.index')->withError('Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
