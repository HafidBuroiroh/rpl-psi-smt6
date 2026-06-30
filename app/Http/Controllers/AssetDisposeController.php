<?php

namespace App\Http\Controllers;

use App\Models\AssetDispose;
use Illuminate\Http\Request;

class AssetDisposeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataset = AssetDispose::orderBy('active', 'desc')->latest()->get();
        return view('dispose.index', compact('dataset'));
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
        $detaildata = AssetDispose::findOrFail($id);
        return view('dispose.detail', compact('detaildata'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AssetDispose $assetDispose)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AssetDispose $assetDispose)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AssetDispose $assetDispose)
    {
        //
    }

    public function done(AssetDispose $dispose)
    {
        if ($dispose->status == 'done') {

            return back()->with(
                'error',
                'Asset already disposed'
            );

        }

        $dispose->update([
            'status'       => 'done',
            'dispose_date' => now(),
            'dispose_by'   => auth()->id(),
            'approved_by'  => auth()->id(),
        ]);

        $dispose->assetTag->update([
            'status'      => 'dispose',
            'disposed_at' => now(),
            'active'      => false,
        ]);

        return back()->with(
            'success',
            'Asset disposed successfully'
        );
    }

    public function cancel(Request $request, AssetDispose $dispose)
    {
        $request->validate([
            'reason_cancel' => 'required'
        ]);

        if ($dispose->status == 'done') {

            return back()->with(
                'error',
                'Asset already disposed'
            );

        }

        $dispose->update([
            'status' => 'cancel',
            'reason_cancel' => $request->reason_cancel,
        ]);

        return back()->with(
            'success',
            'Dispose cancelled successfully'
        );
    }
}
