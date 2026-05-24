<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Asset;

class AssetType extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'active',
    ];

    public function assets()
    {
        return $this->hasMany(Asset::class, 'type_id');
    }
}
