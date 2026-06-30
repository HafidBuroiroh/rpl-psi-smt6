<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetIncoming;
use Illuminate\Http\Request;
use App\Models\ReceiptAsset;
use Illuminate\Support\Facades\DB;


class AssetIncomingController extends Controller
{
    protected function role(){return auth()->user()->role;}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataset = AssetIncoming::orderBy('active', 'desc')->latest()->get();
        return view('incoming.index', compact('dataset'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $asset = Asset::latest()->get();
        return view('incoming.create', compact('asset'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'vendor'   => 'required',
            'note'     => 'required',
            'asset_id' => 'required|exists:assets,id',
            'qty'      => 'required',
            'cost'      => 'required',
        ]);

        $lastIncoming = AssetIncoming::latest('id')->first();

        $nextNumber = 1;

        if ($lastIncoming) {
            $lastNumber = (int) str_replace('IN-', '', $lastIncoming->name);
            $nextNumber = $lastNumber + 1;
        }

        $nameIncoming = 'IN-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        AssetIncoming::create([
            'name'     => $nameIncoming,
            'vendor'   => $request->vendor,
            'note'     => $request->note,
            'asset_id' => $request->asset_id,
            'qty'      => $request->qty,
            'cost'      => $request->cost,
            'active' => true,
            'status'      => 'draft',
        ]);

        return redirect()
        ->route($this->role() . '.incoming.index')
        ->with('success', 'Incoming created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $detaildata = AssetIncoming::with(['asset', 'creator', 'confirmer'])->findOrFail($id);
        $asset = Asset::where('active', true)->orderByDesc('id')->get();
        return view('incoming.detail', compact('detaildata', 'asset'));
    }

    public function confirm($id)
    {
        if (!in_array($this->role(), ['admin', 'pic'])) {
            return back()->with('error', 'Confirm Must be PIC or Admin');
        }

        DB::transaction(function () use ($id) {

            $incoming = AssetIncoming::findOrFail($id);

            if ($incoming->status != 'draft') {
                throw new \Exception('Incoming already confirmed');
            }
            $lastReceipt = ReceiptAsset::orderBy('id', 'desc')->first();

            $nextNumber = 1;

            if ($lastReceipt) {
                $lastNumber = (int) str_replace('RCV-', '', $lastReceipt->name);
                $nextNumber = $lastNumber + 1;
            }

            $nameReceipt = 'RCV-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            $incoming->update([
                'status'       => 'confirmed',
                'confirm_by'   => auth()->id(),
                'confirmed_at' => now(),
            ]);

            ReceiptAsset::create([
                'name'        => $nameReceipt,
                'incoming_id' => $incoming->id,
                'asset_id'    => $incoming->asset_id,
                'qty'         => $incoming->qty,
                'status'      => 'waiting',
            ]);
        });

        return back()->with(
            'success',
            'Incoming confirmed successfully'
        );
    }

    public function cancel($id)
    {
        $incoming = AssetIncoming::findOrFail($id);

        if ($incoming->receipt()->where('status', '!=', 'cancel')->exists()) {
            return back()->with(
                'error',
                'Cannot cancel Incoming. Cancel the receipt document first'
            );
        }

        $incoming->status = 'cancel';
        $incoming->save();

        return back()->with('success', 'Incoming cancelled successfully');
    }

    public function partial_receipt(Request $request, $id)
    {
        $receipt = ReceiptAsset::findOrFail($id);

        $incoming = AssetIncoming::findOrFail($receipt->incoming_id);

        $receivedQty = (int) $request->qty;

        if ($receivedQty >= $incoming->qty) {
            return back()->with(
                'error',
                'Qty receipt must be less than incoming qty'
            );
        }

        $remainingQty = $incoming->qty - $receivedQty;

        DB::transaction(function () use (
            $receipt,
            $incoming,
            $receivedQty,
            $remainingQty
        ) {

            $receipt->update([
                'receive_by' => auth()->id(),
                'receive_date' => now(),
                'status' => 'done',
            ]);

            $incoming->asset->increment(
                'qty',
                $receivedQty
            );

            $incoming->update([
                'status' => 'partial',
            ]);

            $lastReceipt = ReceiptAsset::latest('id')->first();

            $nextNumber = 1;

            if ($lastReceipt) {
                $lastNumber = (int) str_replace(
                    'RCV-',
                    '',
                    $lastReceipt->name
                );

                $nextNumber = $lastNumber + 1;
            }

            ReceiptAsset::create([
                'name' => 'RCV-' . str_pad(
                    $nextNumber,
                    4,
                    '0',
                    STR_PAD_LEFT
                ),
                'incoming_id' => $incoming->id,
                'asset_id' => $incoming->asset_id,
                'qty' => $remainingQty,
                'status' => 'waiting',
            ]);
        });

        return back()->with(
            'success',
            'Partial receipt created'
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AssetIncoming $assetIncoming)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = AssetIncoming::findOrFail($id);
        $request->validate([
            'vendor'   => 'required',
            'note'     => 'required',
            'asset_id' => 'required|exists:assets,id', 
            'qty'      => 'required',
        ]);

        $data->update([
            'vendor'   => $request->vendor,
            'note'     => $request->note,
            'asset_id' => $request->asset_id,
            'qty'      => $request->qty,
            'cost'      => $request->cost,
        ]);

        return redirect()->back()->with('success', 'Data Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public function archive($id)
    {
        $data = AssetIncoming::findOrFail($id);

        $data->update([
            'active' => false
        ]);

        return redirect()->back()
            ->with('success', 'Data archived successfully');
    }
}
