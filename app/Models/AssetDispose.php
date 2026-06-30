<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\AssetTag;
use App\Models\User;

class AssetDispose extends Model
{
    use HasFactory;
    protected $guarded = [];

    
    public function assetTag()
    {
        return $this->belongsTo(AssetTag::class, 'asset_tag_id');
    }
    public function requester()
    {
        return $this->belongsTo(User::class, 'request_by');
    }
    public function disposer()
    {
        return $this->belongsTo(User::class, 'dispose_by');
    }
}
