<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComproRole extends Model
{
    use HasFactory;

    protected $table = 'compro_role';
    protected $primaryKey = 'id_role';
    public $timestamps = true;

    protected $fillable = [
        'nama_role',
    ];

    public function permissions()
    {
        return $this->hasMany(ComproRolePermission::class, 'id_role');
    }
}
