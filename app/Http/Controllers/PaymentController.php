<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Promo;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        return view('payment.index', [
            'title' => 'Keuangan & Pembayaran',
            'payments' => Payment::with(['shipment.sender', 'promo'])->latest()->get(),
        ]);
    }

    public function edit(Payment $payment)
    {
        if ($payment->status === 'Paid') {
            return back()->withError('Pembayaran ini sudah lunas.');
        }

        return view('payment.edit', [
            'title' => 'Proses Pembayaran',
            'payment' => $payment->load('shipment'),
            'promos' => Promo::where('expiry_date', '>=', now())->get(),
        ]);
    }

    public function update(Request $request, Payment $payment)
    {
        $validate = $request->validate([
            'promo_id' => 'nullable|exists:promos,id',
            'payment_method' => 'required|in:Cash,Transfer,E-Wallet',
        ]);

        $discount = 0;
        if ($validate['promo_id']) {
            $promo = Promo::find($validate['promo_id']);
            if ($promo && $promo->expiry_date >= now()) {
                $discount = $promo->discount_amount;
            } else {
                $validate['promo_id'] = null; // Invalid promo
            }
        }

        $finalAmount = max(0, $payment->shipment->total_cost - $discount);

        $payment->update([
            'promo_id' => $validate['promo_id'],
            'amount_paid' => $finalAmount,
            'payment_method' => $validate['payment_method'],
            'status' => 'Paid',
        ]);

        return to_route('payment.index')->withSuccess('Pembayaran berhasil diproses');
    }
}
