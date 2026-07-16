<?php

namespace App\Http\Controllers;

use App\Models\AddressBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AddressBookController extends Controller
{
    public function index()
    {
        return view('address_book.index', [
            'title' => 'Buku Alamat Saya',
            'addresses' => AddressBook::where('user_id', Auth::id())->latest()->get(),
        ]);
    }

    public function create()
    {
        return view('address_book.create', [
            'title' => 'Tambah Buku Alamat',
        ]);
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'contact_name' => 'required',
            'phone' => 'required',
            'full_address' => 'required',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ], [
            'contact_name.required' => 'Nama Kontak wajib diisi',
            'phone.required' => 'Nomor Telepon wajib diisi',
            'full_address.required' => 'Alamat Lengkap wajib diisi',
            'latitude.numeric' => 'Latitude harus berupa angka',
            'longitude.numeric' => 'Longitude harus berupa angka',
        ]);

        $validate['user_id'] = Auth::id();

        DB::beginTransaction();

        try {
            AddressBook::create($validate);
            DB::commit();
            return to_route('address-book.index')->withSuccess('Alamat berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('address-book.create')->withError('Gagal menambahkan data: ' . $e->getMessage());
        }
    }

    public function show(AddressBook $address_book)
    {
        if ($address_book->user_id !== Auth::id()) {
            abort(403);
        }
        return view('address_book.show', [
            'title' => 'Detail Buku Alamat',
            'address' => $address_book,
        ]);
    }

    public function edit(AddressBook $address_book)
    {
        if ($address_book->user_id !== Auth::id()) {
            abort(403);
        }
        return view('address_book.edit', [
            'title' => 'Edit Buku Alamat',
            'address' => $address_book,
        ]);
    }

    public function update(Request $request, AddressBook $address_book)
    {
        if ($address_book->user_id !== Auth::id()) {
            abort(403);
        }
        $validate = $request->validate([
            'contact_name' => 'required',
            'phone' => 'required',
            'full_address' => 'required',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ], [
            'contact_name.required' => 'Nama Kontak wajib diisi',
            'phone.required' => 'Nomor Telepon wajib diisi',
            'full_address.required' => 'Alamat Lengkap wajib diisi',
            'latitude.numeric' => 'Latitude harus berupa angka',
            'longitude.numeric' => 'Longitude harus berupa angka',
        ]);

        DB::beginTransaction();

        try {
            $address_book->update($validate);
            DB::commit();
            return to_route('address-book.index')->withSuccess('Alamat berhasil diubah');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('address-book.edit', $address_book)->withError('Gagal mengubah data: ' . $e->getMessage());
        }
    }

    public function destroy(AddressBook $address_book)
    {
        if ($address_book->user_id !== Auth::id()) {
            abort(403);
        }
        DB::beginTransaction();
        try {
            $address_book->delete();
            DB::commit();
            return to_route('address-book.index')->withSuccess('Alamat berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('address-book.index')->withError('Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
