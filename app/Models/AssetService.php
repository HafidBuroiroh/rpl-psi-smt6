<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\AssetTag;
use App\Models\User;

class AssetService extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function assetTag()
    {
        return $this->belongsTo(AssetTag::class, 'asset_tag_id');
    }
    public function request_user()
    {
        return $this->belongsTo(User::class, 'request_by');
    }
    public function approved_user()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }


}
