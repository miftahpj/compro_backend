<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComproUser extends Model
{
    protected $table = 'compro_user';
    protected $primaryKey = 'id_user';
    protected $fillable = ['nama_user', 'password'];
    public $timestamps = false;

    public function permissions()
    {
        return $this->hasMany(ComproUserPermission::class, 'id_user', 'id_user');
    }

    public function roles()
    {
        return $this->belongsToMany(
            ComproRole::class,
            'compro_user_permission',
            'id_user',
            'id_role'
        );
    }

    public function modules()
    {
        // ambil semua modul lewat role → role_permission
        return $this->roles()
            ->with('modules')
            ->get()
            ->pluck('modules')
            ->flatten()
            ->unique('id_modul');
    }
}
