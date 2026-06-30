<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetType;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\AssetIncoming;
use Illuminate\Support\Facades\DB;

class AssetController extends Controller
{
    protected function role(){return auth()->user()->role;}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataset = Asset::orderBy('active', 'desc')->latest()->get();
        return view('asset.index', compact('dataset'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $assettypes = AssetType::where('active', true)->latest()->get();
        return view('asset.create', compact('assettypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'brand' => 'required',
            'type_id' => 'required|exists:asset_types,id',
            'image_assets' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'required',
        ]);
        $lastAsset = Asset::orderByDesc('id')->first();

        $nextNumber = 1;

        if ($lastAsset) {
            $lastNumber = (int) str_replace('IA-', '', $lastAsset->code_asset);
            $nextNumber = $lastNumber + 1;
        }

        $codeAsset = 'IA-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

        $imagePath = null;

        $data = Asset::create([
            'name' => $request->name,
            'brand' => $request->brand,
            'code_asset' => $codeAsset,
            'type_id' => $request->type_id,
            'created_by' => auth()->id(),
            'image_assets' => $imagePath,
            'description' => $request->description,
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
    public function show($id)
    {
        $detaildata = Asset::with([
            'assetType',
            'incoming',
            'tag',
            'receipt',
            'creator'
        ])->findOrFail($id);

        $assettypes = AssetType::where('active', true)
            ->orderByDesc('id')
            ->get();

        return view('asset.detail', compact(
            'detaildata',
            'assettypes'
        ));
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
    public function update(Request $request, $id)
    {
        $data = Asset::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'code_asset' => 'required|unique:assets,code_asset,' . $data->id,
            'type_id' => 'required|exists:asset_types,id',
            'image_assets' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'required',
        ]);

        $data->update([
            'name' => $request->name,
            'code_asset' => $request->code_asset,
            'type_id' => $request->type_id,
            'description' => $request->description,
        ]);

        if ($request->hasFile('image_assets')) {

            if ($data->image_assets && file_exists(public_path('storage/' . $data->image_assets))) {

                unlink(public_path('storage/' . $data->image_assets));
            }

            $file = $request->file('image_assets');

            $extension = $file->getClientOriginalExtension();

            $filename = $data->id . '.' . $extension;

            $file->move(public_path('storage/assets'), $filename);

            $data->update([
                'image_assets' => 'assets/' . $filename
            ]);
        }

        return redirect()
            ->route($this->role() . '.assets.show', $data->id)
            ->with('success', 'Asset updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = Asset::findOrFail($id);

        $data->delete();

        return redirect()->route($this->role().'.assets.index')->with('success', 'Data deleted successfully');
    }

    public function archive($id)
    {
        $data = Asset::findOrFail($id);
        // dd($data);

        $data->update([
            'active' => false
        ]);

        return redirect()->back()
            ->with('success', 'Data archived successfully');
    }

    public function generateIncoming(Request $request, Asset $asset)
    {
        $request->validate([
            'qty' => 'required|integer|min:1'
        ]);

        DB::transaction(function () use ($request, $asset) {

            $incoming = AssetIncoming::create([
                'name' => $this->generateIncomingCode(),
                'asset_id' => $asset->id,
                'vendor' => $request->vendor,
                'qty' => $request->qty,
                'cost' => $request->cost,
                'active' => true,
                'created_by' => auth()->id(),
                'status' => 'draft',
                'note' => 'Generate From Assets'
            ]);

        });

        return redirect()->route($this->role() . '.incoming.index')->with('success', 'Incoming asset Generated successfully.');
    }

    private function generateIncomingCode()
    {
        $last = AssetIncoming::latest('id')->first();

        $next = $last ? $last->id + 1 : 1;

        return 'INC-' . str_pad(
            $next,
            4,
            '0',
            STR_PAD_LEFT
        );
    }
}
