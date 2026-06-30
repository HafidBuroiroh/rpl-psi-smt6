<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\AssetTag;
use App\Models\User;

class AssetIncoming extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function tag()
    {
        return $this->hasMany(AssetTag::class, 'incoming_source');
    }
    public function receipt()
    {
        return $this->hasMany(ReceiptAsset::class, 'incoming_id');
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function confirmer()
    {
        return $this->belongsTo(User::class, 'confirm_by');
    }
    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }
}
