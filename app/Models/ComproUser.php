<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComproUser extends Model
{
    use HasFactory;

    protected $table = 'compro_user';
    protected $primaryKey = 'id_user';
    public $timestamps = true;

    protected $fillable = [
        'nama_user',
        'password',
    ];

    // Relasi: User punya banyak permission
    public function permissions()
    {
        return $this->hasMany(ComproUserPermission::class, 'id_user');
    }
}
