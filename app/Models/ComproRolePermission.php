<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComproRolePermission extends Model
{
    use HasFactory;

    protected $table = 'compro_role_permission';
    protected $primaryKey = 'id_role_permission';
    public $timestamps = true;

    protected $fillable = [
        'id_role',
        'id_modul',
    ];

    public function role()
    {
        return $this->belongsTo(ComproRole::class, 'id_role');
    }

    public function modul()
    {
        return $this->belongsTo(ComproModul::class, 'id_modul');
    }
}
