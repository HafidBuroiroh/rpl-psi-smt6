<?php

namespace App\Http\Controllers;

use App\Models\AssetDispose;
use App\Models\AssetService;
use App\Models\AssetTag;
use Illuminate\Http\Request;

class AssetTagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataset = AssetTag::orderBy('active', 'desc')->orderBy('status', 'asc')->latest()->get();
        return view('assettag.index', compact('dataset'));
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $detaildata = AssetTag::with(['asset'])->findOrFail($id);

        return view('assettag.detail', compact('detaildata'));
    }

    public function service(Request $request, $id)
    {
        $tag = AssetTag::findOrFail($id);

        if (in_array($tag->status, ['dispose', 'in_service'])) {
            return back()->with(
                'error',
                'Asset tidak dapat dikirim ke service'
            );
        }

        $request->validate([
            'reason' => 'required|string',
            'cost_service' => 'required',
            'condition_asset' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $conditionAsset = null;

        if ($request->hasFile('condition_asset')) {

            $file = $request->file('condition_asset');
            $filename = 'service_' . time() . '.' . $file->extension();

            $file->move(
                public_path('storage/service'),
                $filename
            );

            $conditionAsset = 'service/' . $filename;
        }

        $lastService = AssetService::latest('id')->first();

        $nextNumber = 1;

        if ($lastService) {

            $lastNumber = (int) str_replace(
                'SRV-',
                '',
                $lastService->name
            );

            $nextNumber = $lastNumber + 1;
        }

        $nameService = 'SRV-' . str_pad(
            $nextNumber,
            4,
            '0',
            STR_PAD_LEFT
        );

        AssetService::create([
            'name'             => $nameService,
            'asset_tag_id'     => $tag->id,
            'reason'           => $request->reason,
            'cost_service'     => $request->cost_service,
            'condition_asset'  => $conditionAsset,
            'status'           => 'draft',
            'service_date'     => now(),
            'request_by'       => auth()->id(),
            'active'           => true,
        ]);

        $tag->update([
            'status' => 'in_service'
        ]);

        return back()->with(
            'success',
            'Asset sent to service'
        );
    }

    public function dispose(Request $request, $id)
    {
        $tag = AssetTag::findOrFail($id);

        if (in_array($tag->status, ['dispose', 'in_service'])) {

            return back()->with(
                'error',
                'Asset tidak dapat di dispose'
            );

        }

        $request->validate([
            'reason' => 'required|string',
            'condition_asset' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $conditionAsset = null;

        if ($request->hasFile('condition_asset')) {

            $file = $request->file('condition_asset');

            $filename = 'dispose_' . time() . '.' . $file->extension();

            $file->move(
                public_path('storage/dispose'),
                $filename
            );

            $conditionAsset = 'dispose/' . $filename;
        }

        $lastDispose = AssetDispose::latest('id')->first();

        $nextNumber = 1;

        if ($lastDispose) {

            $lastNumber = (int) str_replace(
                'DSP-',
                '',
                $lastDispose->name
            );

            $nextNumber = $lastNumber + 1;
        }

        $nameDispose = 'DSP-' . str_pad(
            $nextNumber,
            4,
            '0',
            STR_PAD_LEFT
        );

        AssetDispose::create([
            'name'            => $nameDispose,
            'asset_tag_id'    => $tag->id,
            'reason'          => $request->reason,
            'condition_asset' => $conditionAsset,
            'status'          => 'draft',
            'request_by'      => auth()->id(),
            'active'          => true,
        ]);

        $tag->update([
            'status' => 'dispose'
        ]);

        return back()->with(
            'success',
            'Dispose request created'
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AssetTag $assetTag)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AssetTag $assetTag)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AssetTag $assetTag)
    {
        //
    }
}
