<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetType;
use App\Models\User;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    protected function role(){return auth()->user()->role;}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataset = Asset::latest()->get();
        return view('asset.index', compact('dataset'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $assettypes = AssetType::all();
        return view('asset.create', compact('assettypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'code_asset' => 'required|unique:assets,code_asset',
            'type_id' => 'required|exists:asset_types,id',
            'purchase_price' => 'required|numeric',
            'image_assets' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'required',
        ]);

        $imagePath = null;

        $data = Asset::create([
            'name' => $request->name,
            'code_asset' => $request->code_asset,
            'type_id' => $request->type_id,
            'created_by' => auth()->id(),
            'image_assets' => $imagePath,
            'description' => $request->description,
            'purchase_price' => $request->purchase_price,
            'active' => true,
        ]);

        if ($request->hasFile('image_assets')) {

            $file = $request->file('image_assets');

            $extension = $file->getClientOriginalExtension();

            $filename = $data->id . '.' . $extension;

            $file->move(public_path('storage/assets'), $filename);

            $data->update([
                'image_assets' => 'assets/' . $filename
            ]);
        }

        return redirect()
            ->route($this->role() . '.assets.index')
            ->with('success', 'Asset created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Asset $asset)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Asset $asset)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Asset $asset)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Asset $asset)
    {
        //
    }
}
