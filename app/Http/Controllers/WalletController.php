<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    public function index()
    {
        $wallet = Wallet::firstOrCreate(
            ['user_id' => Auth::id()],
            ['balance' => 0]
        );

        $transactions = $wallet->transactions()->latest()->paginate(10);

        return view('wallet.index', [
            'title' => 'Corporate Wallet',
            'wallet' => $wallet,
            'transactions' => $transactions,
        ]);
    }

    public function topup(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10000',
        ]);

        $wallet = Wallet::firstOrCreate(
            ['user_id' => Auth::id()],
            ['balance' => 0]
        );

        DB::transaction(function () use ($wallet, $request) {
            $wallet->increment('balance', $request->amount);

            $wallet->transactions()->create([
                'type' => 'Credit',
                'amount' => $request->amount,
                'description' => 'Top Up Saldo Wallet',
                'reference_id' => 'TOPUP-' . time(),
            ]);
        });

        return back()->withSuccess('Top Up sebesar Rp ' . number_format($request->amount, 0, ',', '.') . ' berhasil ditambahkan.');
    }
}
