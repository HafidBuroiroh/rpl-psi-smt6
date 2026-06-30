<?php

namespace App\Http\Controllers;
use App\Models\Asset;
use App\Models\AssetIncoming;
use App\Models\ReceiptAsset;
use App\Models\AssetAssignment;
use App\Models\AssetService;
use App\Models\AssetDispose;
use App\Models\AssetTag;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admindashboard(){
        return view('admin.index', [
            'totalAssets' => Asset::count(),
            'totalAssetTags' => AssetTag::count(),

            'incomingDraft' => AssetIncoming::where('status', 'draft')->count(),
            'incomingPartial' => AssetIncoming::where('status', 'partial')->count(),
            'incomingDone' => AssetIncoming::where('status', 'done')->count(),

            'receiptWaiting' => ReceiptAsset::where('status', 'waiting')->count(),

            'assetAssigned' => AssetTag::where('status', 'assign')->count(),
            'assetService' => AssetTag::where('status', 'in_service')->count(),
            'assetDispose' => AssetTag::where('status', 'dispose')->count(),
        ]);
    }

    public function picdashboard(){
        return view('pic.index', [
            'totalAssets' => Asset::count(),
            'totalAssetTags' => AssetTag::count(),

            'incomingDraft' => AssetIncoming::where('status', 'draft')->count(),
            'incomingPartial' => AssetIncoming::where('status', 'partial')->count(),
            'incomingDone' => AssetIncoming::where('status', 'done')->count(),

            'receiptWaiting' => ReceiptAsset::where('status', 'waiting')->count(),

            'assetAssigned' => AssetTag::where('status', 'assign')->count(),
            'assetService' => AssetTag::where('status', 'in_service')->count(),
            'assetDispose' => AssetTag::where('status', 'dispose')->count(),
        ]);
    }
}
