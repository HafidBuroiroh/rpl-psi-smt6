<?php

namespace App\Http\Controllers;

use App\Models\Adjustment;
use App\Models\Asset;
use App\Models\AssetTag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdjustmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataset = Adjustment::orderBy('active', 'desc')->latest()->get();
        return view('adjustment.index', compact('dataset'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $assets = Asset::where('active', true)
        ->latest()
        ->get();

        return view('adjustment.create', compact('assets'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'type'     => 'required|in:in,out',
            'qty'      => 'required|integer|min:1',
            'cost'     => 'nullable|numeric|min:0',
            'reason'   => 'required|string',
        ]);

        $lastAdjustment = Adjustment::where('name', 'like', 'ADJ-%')
            ->orderByDesc('id')
            ->first();

        $lastNumber = 0;

        if ($lastAdjustment) {
            preg_match('/(\d+)$/', $lastAdjustment->name, $matches);

            if (isset($matches[1])) {
                $lastNumber = (int) $matches[1];
            }
        }

        $sequence = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

        $name = 'ADJ-' . $sequence;

        Adjustment::create([
            'name'         => $name,
            'asset_id'     => $request->asset_id,
            'type'         => $request->type,
            'status'       => 'draft',
            'reason'       => $request->reason,
            'qty'          => $request->qty,
            'cost'         => $request->cost ?? 0,
            'created_by'   => auth()->id(),
            'confirm_by'   => null,
            'confirmed_at' => null,
            'active'       => true,
        ]);

        return redirect()
            ->route(auth()->user()->role . '.adjustment.index')
            ->with('success', 'Adjustment berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $detaildata = Adjustment::findOrFail($id);

        $assets = Asset::where('active', true)->get();

        return view('adjustment.detail', compact('detaildata','assets'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Adjustment $adjustment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $adjustment = Adjustment::findOrFail($id);

        if ($adjustment->status != 'draft') {
            return redirect()->back()->with(
                'error',
                'Hanya adjustment draft yang dapat diedit.'
            );
        }

        $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'type' => 'required|in:in,out',
            'qty' => 'required|integer|min:1',
            'cost' => 'required|numeric|min:0',
            'reason' => 'required|string',
        ]);

        if ($request->type == 'out') {

            $availableCount = AssetTag::where(
                    'asset_id',
                    $request->asset_id
                )
                ->where('status', 'available')
                ->where('active', true)
                ->count();

            if ($availableCount < $request->qty) {

                return redirect()->back()->with(
                    'error',
                    'Asset tag available hanya ' .
                    $availableCount .
                    ', sedangkan adjustment out membutuhkan ' .
                    $request->qty
                );
            }
        }

        $adjustment->update([
            'asset_id' => $request->asset_id,
            'type' => $request->type,
            'qty' => $request->qty,
            'cost' => $request->cost,
            'reason' => $request->reason,
        ]);

        return redirect()->back()->with(
            'success',
            'Adjustment berhasil diperbarui.'
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Adjustment $adjustment)
    {
        //
    }

    public function cancel($id)
    {
        $adjustment = Adjustment::findOrFail($id);

        if ($adjustment->status == 'done') {
            return back()->with(
                'error',
                'Adjustment yang sudah selesai tidak dapat dibatalkan'
            );
        }

        $adjustment->update([
            'status' => 'cancel'
        ]);

        return back()->with(
            'success',
            'Adjustment berhasil dibatalkan'
        );
    }

    public function confirm($id)
    {
        $adjustment = Adjustment::findOrFail($id);

        if ($adjustment->status != 'draft') {
            return back()->with(
                'error',
                'Adjustment sudah diproses.'
            );
        }

        if ($adjustment->qty <= 0) {
            return back()->with(
                'error',
                'Qty tidak boleh 0 atau kurang.'
            );
        }

        $asset = Asset::findOrFail($adjustment->asset_id);

        DB::transaction(function () use ($adjustment, $asset) {

            if ($adjustment->type == 'in') {

                $prefix = strtoupper($asset->code_asset);

                $lastTag = AssetTag::where(
                    'asset_id',
                    $asset->id
                )->count();

                for ($i = 1; $i <= $adjustment->qty; $i++) {

                    $sequence = str_pad(
                        $lastTag + $i,
                        4,
                        '0',
                        STR_PAD_LEFT
                    );

                    AssetTag::create([
                        'name' => $prefix . '/' . $sequence,
                        'asset_id' => $asset->id,
                        'status' => 'available',
                        'adjustment_source_id' => $adjustment->id,
                        'active' => true
                    ]);
                }

            } else {

                $availableTags = AssetTag::where(
                        'asset_id',
                        $asset->id
                    )
                    ->where('status', 'available')
                    ->where('active', true)
                    ->orderBy('id')
                    ->take($adjustment->qty)
                    ->get();

                if (
                    $availableTags->count() <
                    $adjustment->qty
                ) {
                    throw new \Exception(
                        'Jumlah asset tag available tidak mencukupi untuk adjustment out.'
                    );
                }

                foreach ($availableTags as $tag) {

                    $tag->update([
                        'status' => 'dispose',
                        'adjustment_source_id' => $adjustment->id,
                    ]);
                }
            }

            $adjustment->update([
                'status' => 'done',
                'confirm_by' => auth()->id(),
                'confirmed_at' => now(),
            ]);
        });

        return back()->with(
            'success',
            'Adjustment berhasil di-confirm.'
        );
    }
}
