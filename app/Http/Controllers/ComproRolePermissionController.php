<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComproRolePermission extends Model
{
    protected $table = 'compro_role_permission';
    protected $primaryKey = 'id_role_permission';
    public $timestamps = false;

    public function role()
    {
        return $this->belongsTo(ComproRole::class, 'id_role', 'id_role');
    }

    public function module()
    {
        return $this->belongsTo(ComproModul::class, 'id_modul', 'id_modul');
    }
}
