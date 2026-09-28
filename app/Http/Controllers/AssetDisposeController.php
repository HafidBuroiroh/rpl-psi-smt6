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
        $this->calculateDecision($dispose->assetTag);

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

        $this->calculateDecision($dispose->assetTag);

        return back()->with(
            'success',
            'Dispose cancelled successfully'
        );
    }

    private function calculateDecision($tag)
    {
        $score = 0;

        // Asset Age (40)
        $age = $tag->purchase_date
            ? \Carbon\Carbon::parse($tag->purchase_date)->diffInYears(now())
            : 0;

        if ($age <= 2) {
            $score += 40;
        } elseif ($age <= 5) {
            $score += 30;
        } elseif ($age <= 7) {
            $score += 15;
        }

        // Service Count (25)
        if ($tag->service_count == 0) {
            $score += 25;
        } elseif ($tag->service_count == 1) {
            $score += 20;
        } elseif ($tag->service_count == 2) {
            $score += 15;
        } elseif ($tag->service_count == 3) {
            $score += 10;
        }

        // Assignment Count (20)
        if ($tag->assign_count <= 10) {
            $score += 20;
        } elseif ($tag->assign_count <= 20) {
            $score += 15;
        } elseif ($tag->assign_count <= 30) {
            $score += 10;
        }

        // Total Service Cost (15)
        $totalCost = \App\Models\AssetService::where('asset_tag_id', $tag->id)
            ->where('status', 'done_service')
            ->sum('cost_service');

        if ($totalCost == 0) {
            $score += 15;
        } elseif ($totalCost < 5000000) {
            $score += 10;
        } elseif ($totalCost <= 10000000) {
            $score += 5;
        }

        if ($score >= 85) {
            $recommendation = 'sangat_layak';
        } elseif ($score >= 70) {
            $recommendation = 'layak';
        } elseif ($score >= 40) {
            $recommendation = 'butuh_penggantian';
        } else {
            $recommendation = 'dispose';
        }

        $tag->update([
            'decision_score' => $score,
            'recommendation' => $recommendation,
            'evaluation_date' => now(),
        ]);
    }
}
