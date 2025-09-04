<?php

namespace App\Models;


use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;



class Admin extends Authenticatable
{

    use HasRoles;


    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    // اجعل الحارس الافتراضي للأدوار/الصلاحيات هو admin

    protected $guard_name = 'admin';
    
}
