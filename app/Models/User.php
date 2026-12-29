<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Role;

#[Fillable(['name', 'email', 'password','role_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens,HasFactory, Notifiable;
    protected $fillable=[
        'name', 'email', 'password','role_id'
    ];
    protected $hidden=[
        'password',
    ];
  public function role(){
           return $this->belongsTo(Role::class);
  }
  public function hasPermission($permissionName)
{
 if (!$this->role) {
     return false;
    }
return $this->role->permissions()->where('permission_name', $permissionName)->exists();
}
}
