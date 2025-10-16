<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComproModul extends Model
{
    use HasFactory;

    protected $table = 'compro_modul';
    protected $primaryKey = 'id_modul';
    public $timestamps = true;

    protected $fillable = [
        'nama_modul',
    ];

    public function permissions()
    {
        return $this->hasMany(ComproRolePermission::class, 'id_modul');
    }
}
