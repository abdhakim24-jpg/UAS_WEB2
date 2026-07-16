<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CodController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['shipment', 'collectedBy'])
            ->where('is_cod', true)
            ->where('status', 'Paid')
            ->latest()
            ->get();

        return view('cod.index', [
            'title' => 'Rekonsiliasi COD',
            'payments' => $payments
        ]);
    }

    public function reconcile(Request $request)
    {
        $validate = $request->validate([
            'payment_ids' => 'required|array',
            'payment_ids.*' => 'exists:payments,id'
        ]);

        Payment::whereIn('id', $validate['payment_ids'])
            ->update([
                'is_reconciled' => true,
                // optionally we could record who reconciled it
            ]);

        return back()->withSuccess('Rekonsiliasi pembayaran COD berhasil diproses!');
    }
}
