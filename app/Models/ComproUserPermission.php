<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComproUserPermission extends Model
{
    use HasFactory;

    protected $table = 'compro_user_permission';
    protected $primaryKey = 'id_user_permission';
    public $timestamps = true;

    protected $fillable = [
        'id_user',
        'id_role',
    ];

    public function user()
    {
        return $this->belongsTo(ComproUser::class, 'id_user');
    }

    public function role()
    {
        return $this->belongsTo(ComproRole::class, 'id_role');
    }
}
