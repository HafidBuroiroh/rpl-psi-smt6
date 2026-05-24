<?php

namespace App\Http\Controllers;

use App\Models\AssetType;
use Illuminate\Http\Request;

class AssetTypeController extends Controller
{
    protected function role(){return auth()->user()->role;}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataset = AssetType::orderBy('active', 'desc')->latest()->get();
        return view('assettype.index', compact('dataset'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('assettype.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
        ]);

        AssetType::create([
            'name' => $request->name,
            'description' => $request->description,
            'active' => true,
        ]);

        return redirect()->route(
            auth()->user()->role . '.assets-type.index'
        )->with('success', 'Data created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(AssetType $assetType, $id)
    {
        $detaildata = AssetType::findorfail($id);
        return view('assettype.detail', compact('detaildata'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AssetType $assetType)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AssetType $assetType, $id)
    {
        $data = AssetType::findOrFail($id);

        $data->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->back()
            ->with('success', 'Data updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AssetType $assetType, $id)
    {
        $data = AssetType::findOrFail($id);

        $data->delete();

        return redirect()->route($this->role().'.assets-type.index')->with('success', 'Data deleted successfully');
    }

    public function archive($id)
    {
        $data = AssetType::findOrFail($id);
        // dd($data);

        $data->update([
            'active' => false
        ]);

        return redirect()->back()
            ->with('success', 'Data archived successfully');
    }
}
