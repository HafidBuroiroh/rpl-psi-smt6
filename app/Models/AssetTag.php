<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Asset;
use App\Models\AssetIncoming;
use App\Models\User;
use App\Models\AssetService;
use App\Models\AssetDispose;

class AssetTag extends Model
{
    use HasFactory;
    protected $guarded = [];

    
    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }
    public function incoming()
    {
        return $this->belongsTo(AssetIncoming::class, 'incoming_source');
    }
    public function services()
    {
        return $this->belongsTo(AssetService::class, 'asset_tag_id');
    }
    public function adjustment()
    {
        return $this->belongsTo(Adjustment::class, 'adjustment_source_id');
    }
    public function assign()
    {
        return $this->hasMany(AssetAssignment::class, 'asset_tag_id');
    }
    public function dispose()
    {
        return $this->hasMany(AssetDispose::class, 'asset_tag_id');
    }
    
    public function assetAssignments(){
        return $this->belongsToMany(AssetAssignment::class, 'asset_assignment_tag', 'asset_tag_id', 'assignment_id');
    }
}
