<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adjustment extends Model
{
    use HasFactory;
    protected $guarded = [];

    
    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function confirmer()
    {
        return $this->belongsTo(User::class, 'confirm_by');
    }

    public function assetTag()
    {
        return $this->hasMany(AssetTag::class, 'adjustment_source_id');
    }
}
