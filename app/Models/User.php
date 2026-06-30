<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Asset;
use App\Models\AssetTag;
use App\Models\AssetDispose;
use App\Models\AssetAssignment;
use App\Models\AssetIncoming;
use App\Models\AssetService;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function assets()
    {
        return $this->hasMany(Asset::class, 'created_by');
    }
    public function tag()
    {
        return $this->hasMany(AssetTag::class, 'current_user_id');
    }
    public function request_by()
    {
        return $this->hasMany(AssetDispose::class, 'request_by');
    }
    public function dispose_by()
    {
        return $this->hasMany(AssetDispose::class, 'dispose_by');
    }
    public function incoming()
    {
        return $this->hasMany(AssetIncoming::class, 'created_by');
    }
    public function request_service()
    {
        return $this->hasMany(AssetService::class, 'request_by');
    }
    public function approved_service()
    {
        return $this->hasMany(AssetService::class, 'approved_by');
    }
    public function receipt()
    {
        return $this->hasMany(ReceiptAsset::class, 'receive_by');
    }
    public function workplaces()
    {
        return $this->belongsToMany(
            Workplace::class,
            'workplace_user',
            'user_id',
            'workplace_id'
        );
    }
}
