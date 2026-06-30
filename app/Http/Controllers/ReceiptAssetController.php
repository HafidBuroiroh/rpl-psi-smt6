<?php

namespace App\Http\Controllers;

use App\Models\ReceiptAsset;
use Illuminate\Http\Request;
use App\Models\AssetTag;

class ReceiptAssetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataset = ReceiptAsset::latest()->get();
        return view('receipt.index', compact('dataset'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $detaildata = ReceiptAsset::findOrFail($id);
        return view('receipt.detail', compact('detaildata'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ReceiptAsset $receiptAsset)
    {
        //
    }

    public function confirm(Request $request, $id)
    {
        $receipt = ReceiptAsset::findOrFail($id);

        if ($receipt->qty <= 0) {
            return redirect()->back()->with('error', 'Qty tidak boleh 0 atau kurang untuk confirm receipt.');
        }


        $incomingQty = $receipt->incoming->qty ?? 0;

        $totalReceived = ReceiptAsset::where('incoming_id', $receipt->incoming_id)
            ->where('status', 'done')
            ->sum('qty');

        if (($totalReceived + $receipt->qty) > $incomingQty) {
            return redirect()->back()->with(
                'error',
                'Qty receipt melebihi incoming. Cek ulang Quantity Incoming & Receipt.'
            );
        }

        if (!$receipt->receive_doc) {
            return redirect()->back()->with('error', 'Receive document wajib diupload sebelum confirm.');
        }

        $receipt->status = 'done';
        $receipt->receive_by = auth()->id();
        $receipt->receive_date = now();
        $receipt->save();

        $asset = $receipt->asset;
        $prefix = strtoupper($asset->code_asset); // IA-001

        $lastTag = AssetTag::where('asset_id', $asset->id)->count();

        for ($i = 1; $i <= $receipt->qty; $i++) {

            $sequence = str_pad($lastTag + $i, 4, '0', STR_PAD_LEFT);

            AssetTag::create([
                'name' => $prefix . '/' . $sequence,
                'asset_id' => $asset->id,
                'status' => 'available',
                'incoming_source' => $receipt->incoming_id,
                'active' => true
            ]);
        }

        return redirect()->back()->with('success', 'Receipt berhasil di-confirm.');
    }

    public function cancel($id)
    {
        $receipt = ReceiptAsset::findOrFail($id);

        $receipt->status = 'cancel';
        $receipt->save();

        return back()->with('success', 'Receipt cancelled successfully');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = ReceiptAsset::findOrFail($id);

        $request->validate([
            'qty' => 'required|numeric|min:0',
        ]);

        if ($request->hasFile('receive_doc')) {

            // hapus file lama
            if ($data->receive_doc && file_exists(public_path('storage/' . $data->receive_doc))) {
                unlink(public_path('storage/' . $data->receive_doc));
            }

            $file = $request->file('receive_doc');

            $extension = $file->getClientOriginalExtension();

            $filename = 'receipt_' . $data->id . '.' . $extension;

            $file->move(public_path('storage/receive_docs'), $filename);

            $data->receive_doc = 'receive_docs/' . $filename;
        }

        $data->update([
            'qty' => $request->qty
        ]);

        $data->save();

        return redirect()->back()->with('success', 'Data Updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ReceiptAsset $receiptAsset)
    {
        //
    }
}
