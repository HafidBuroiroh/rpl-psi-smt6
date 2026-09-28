<?php

namespace App\Http\Controllers;

use App\Models\AssetService;
use Illuminate\Http\Request;

class AssetServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataset = AssetService::orderBy('active', 'desc')->latest()->get();
        return view('service.index', compact('dataset'));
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
        $detaildata = AssetService::findOrFail($id);
        return view('service.detail', compact('detaildata'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AssetService $assetService)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AssetService $assetService)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AssetService $assetService)
    {
        //
    }

    public function done(AssetService $service)
    {
        if ($service->status == 'done_service') {

            return back()->with(
                'error',
                'Service already completed'
            );

        }

        $service->update([
            'status'           => 'done_service',
            'end_service_date' => now(),
        ]);
        $this->calculateDecision($service->assetTag);

        $service->assetTag->update([
            'status'            => 'available',
            'last_service_date' => now(),
            'service_count'     => $service->assetTag->service_count + 1,
        ]);

        return back()->with(
            'success',
            'Service completed successfully'
        );
    }

    public function cancel(Request $request, AssetService $service)
    {
        $request->validate([
            'reason_cancel' => 'required'
        ]);

        if ($service->status == 'done_service') {
            return back()->with(
                'error',
                'Service already completed'
            );
        }

        $service->update([
            'status' => 'cancel',
            'reason_cancel' => $request->reason_cancel,
        ]);
        $this->calculateDecision($service->assetTag);

        $service->assetTag->update([
            'status' => 'available'
        ]);

        return back()->with(
            'success',
            'Service cancelled successfully'
        );
    }

    public function confirm($id)
    {
        $service = AssetService::findOrFail($id);
        if ($service->status != 'draft') {

            return back()->with(
                'error',
                'Only draft service can be confirmed'
            );

        }
        if ($service->cost_service <= 0) {

            return back()->with(
                'error',
                'Cost Must be > 0'
            );

        }

        $service->update([
            'status' => 'in_service',
            'service_date' => now(),
            'approved_by' => auth()->id(),
        ]);

        $service->assetTag->update([
            'status' => 'in_service'
        ]);
        $this->calculateDecision($service->assetTag);

        return back()->with(
            'success',
            'Service confirmed successfully'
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
        $totalCost = AssetService::where('asset_tag_id', $tag->id)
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
