<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Store extends Model
{
    use HasFactory, SoftDeletes;

     /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'store_name',
        'address',
        'latitude',
        'longitude',
        'pin_code'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function scopeGetStoreOwners($query)
    {
        return $query->with(['users' => function($query){
            $query->where('store_role', 'owner');
        }])->first();
    }

}
