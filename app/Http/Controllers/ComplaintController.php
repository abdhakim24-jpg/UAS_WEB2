<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    public function index()
    {
        if (in_array(Auth::user()->role, ['Superadmin', 'Admin'])) {
            $complaints = Complaint::with(['shipment', 'user'])->latest()->get();
        } else {
            $complaints = Complaint::with('shipment')->where('user_id', Auth::id())->latest()->get();
        }

        return view('complaint.index', [
            'title' => 'Layanan Keluhan Pelanggan',
            'complaints' => $complaints
        ]);
    }

    public function create()
    {
        // For customer, show their shipments. For admin, maybe all?
        if (in_array(Auth::user()->role, ['Superadmin', 'Admin'])) {
            $shipments = Shipment::latest()->get();
        } else {
            $shipments = Shipment::where('sender_id', Auth::id())->orWhere('receiver_id', Auth::id())->latest()->get();
        }

        return view('complaint.create', [
            'title' => 'Buat Tiket Keluhan Baru',
            'shipments' => $shipments
        ]);
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'shipment_id' => 'required|exists:shipments,id',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'is_claim' => 'nullable|boolean',
            'claim_amount' => 'required_if:is_claim,1|nullable|numeric|min:0',
            'evidence' => 'required_if:is_claim,1|nullable|image|max:2048'
        ]);

        $data = [
            'shipment_id' => $validate['shipment_id'],
            'user_id' => Auth::id(),
            'subject' => $validate['subject'],
            'description' => $validate['description'],
            'status' => 'Open',
        ];

        if (!empty($validate['is_claim'])) {
            $data['is_claim'] = true;
            $data['claim_amount'] = $validate['claim_amount'];
            $data['claim_status'] = 'Pending';
            
            if ($request->hasFile('evidence')) {
                $data['evidence_path'] = $request->file('evidence')->store('evidences', 'public');
            }
        }

        Complaint::create($data);

        return to_route('complaint.index')->withSuccess('Tiket keluhan berhasil dibuat.');
    }

    public function edit(Complaint $complaint)
    {
        if (!in_array(Auth::user()->role, ['Superadmin', 'Admin'])) {
            abort(403, 'Unauthorized action.');
        }

        return view('complaint.edit', [
            'title' => 'Tindak Lanjut Keluhan',
            'complaint' => $complaint->load(['shipment', 'user'])
        ]);
    }

    public function update(Request $request, Complaint $complaint)
    {
        if (!in_array(Auth::user()->role, ['Superadmin', 'Admin'])) {
            abort(403, 'Unauthorized action.');
        }

        $rules = [
            'status' => 'required|in:Open,Investigating,Closed',
        ];

        if ($complaint->is_claim) {
            $rules['claim_status'] = 'required|in:Pending,Approved,Rejected,Paid';
        }

        $validate = $request->validate($rules);

        $data = ['status' => $validate['status']];
        if (isset($validate['claim_status'])) {
            $data['claim_status'] = $validate['claim_status'];
        }

        $complaint->update($data);

        return to_route('complaint.index')->withSuccess('Status keluhan & klaim berhasil diperbarui.');
    }
}
