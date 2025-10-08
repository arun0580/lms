<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'role',
        //'gender',
        'store_role'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function isAdmin() {
        return $this->role === 'admin';
    }

    public function isTrainee() {
        return $this->role === 'trainee';
    }

    public function isTrainer() {
        return $this->role === 'trainer';
    }
    
    public function isSalesManager() {
        return $this->role === 'sales manager';
    }

    public function isStore() {
        return $this->role === 'store';
    }

    public function store(){
        return $this->hasOne(Store::class,'id','store_id');
    }

    public function traineeTest(){
        return $this->hasMany(TraineeTest::class,'user_id','id');
    }

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
