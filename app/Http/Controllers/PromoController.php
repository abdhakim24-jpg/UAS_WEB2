<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PromoController extends Controller
{
    public function index()
    {
        return view('promo.index', [
            'title' => 'Daftar Promo',
            'promos' => Promo::latest()->get(),
        ]);
    }

    public function create()
    {
        return view('promo.create', [
            'title' => 'Tambah Promo',
        ]);
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'promo_code' => 'required|unique:promos,promo_code',
            'discount_amount' => 'required|numeric|min:1',
            'valid_until' => 'required|date',
        ], [
            'promo_code.required' => 'Kode Promo wajib diisi',
            'promo_code.unique' => 'Kode Promo sudah terdaftar',
            'discount_amount.required' => 'Nominal Diskon wajib diisi',
            'discount_amount.numeric' => 'Nominal Diskon harus berupa angka',
            'valid_until.required' => 'Batas Waktu wajib diisi',
            'valid_until.date' => 'Format Batas Waktu tidak valid',
        ]);

        DB::beginTransaction();

        try {
            Promo::create($validate);
            DB::commit();
            return to_route('promo.index')->withSuccess('Data promo berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('promo.create')->withError('Gagal menambahkan data: ' . $e->getMessage());
        }
    }

    public function show(Promo $promo)
    {
        return view('promo.show', [
            'title' => 'Detail Promo',
            'promo' => $promo,
        ]);
    }

    public function edit(Promo $promo)
    {
        return view('promo.edit', [
            'title' => 'Edit Promo',
            'promo' => $promo,
        ]);
    }

    public function update(Request $request, Promo $promo)
    {
        $validate = $request->validate([
            'promo_code' => 'required|unique:promos,promo_code,' . $promo->id,
            'discount_amount' => 'required|numeric|min:1',
            'valid_until' => 'required|date',
        ], [
            'promo_code.required' => 'Kode Promo wajib diisi',
            'promo_code.unique' => 'Kode Promo sudah terdaftar',
            'discount_amount.required' => 'Nominal Diskon wajib diisi',
            'discount_amount.numeric' => 'Nominal Diskon harus berupa angka',
            'valid_until.required' => 'Batas Waktu wajib diisi',
            'valid_until.date' => 'Format Batas Waktu tidak valid',
        ]);

        DB::beginTransaction();

        try {
            $promo->update($validate);
            DB::commit();
            return to_route('promo.index')->withSuccess('Data promo berhasil diubah');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('promo.edit', $promo)->withError('Gagal mengubah data: ' . $e->getMessage());
        }
    }

    public function destroy(Promo $promo)
    {
        DB::beginTransaction();
        try {
            $promo->delete();
            DB::commit();
            return to_route('promo.index')->withSuccess('Data promo berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('promo.index')->withError('Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
