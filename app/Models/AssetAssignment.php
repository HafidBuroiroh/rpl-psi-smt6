<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\AssetTag;
use App\Models\User;

class AssetAssignment extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function assetTags() {

        return $this->belongsToMany(AssetTag::class, 'asset_assignment_tag', 'assignment_id', 'asset_tag_id');

    }
    public function workplace()
    {
        return $this->belongsTo(Workplace::class, 'workplace_id');
    }
}
