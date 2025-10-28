<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles';
    
    protected $fillable = [
        'ten_vai_tro',
        'mo_ta'
    ];

    public $timestamps = true;

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_roles');
    }
}