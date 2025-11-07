<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComproRole extends Model
{
    protected $table = 'compro_role';
    protected $primaryKey = 'id_role';
    protected $fillable = ['nama_role'];
    public $timestamps = false;

    public function permissions()
    {
        return $this->hasMany(ComproRolePermission::class, 'id_role', 'id_role');
    }

    public function modules()
    {
        return $this->belongsToMany(
            ComproModul::class,
            'compro_role_permission',
            'id_role',
            'id_modul'
        );
    }
}
