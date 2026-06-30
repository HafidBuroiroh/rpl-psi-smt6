<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\AssetType;
use App\Models\User;
use App\Models\AssetIncoming;
use App\Models\ReceiptAsset;

class Asset extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function assetType()
    {
        return $this->belongsTo(AssetType::class, 'type_id');
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function tag()
    {
        return $this->hasMany(AssetTag::class, 'asset_id');
    }
    public function incoming()
    {
        return $this->hasMany(AssetIncoming::class, 'asset_id');
    }
    public function receipt()
    {
        return $this->hasMany(ReceiptAsset::class, 'asset_id');
    }
}
