<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\AssetType;
use App\Models\User;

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
}
