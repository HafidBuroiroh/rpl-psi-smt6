<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\AssetIncoming;
use App\Models\User;
use App\Models\Asset;

class ReceiptAsset extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function incoming()
    {
        return $this->belongsTo(AssetIncoming::class, 'incoming_id');
    }
    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receive_by');
    }
}
