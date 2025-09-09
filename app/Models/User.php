<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Stancl\Tenancy\Database\Concerns\HasDomains;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasDomains;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    public function tenant()
    {
        return $this->hasOne(Tenant::class, 'user_id');
    }

}
