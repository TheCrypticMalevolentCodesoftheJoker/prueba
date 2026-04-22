<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

/**
 * @property int $UsuarioID
 * @property string $Nombre
 * @property string $Apellidos
 * @property string|null $Telefono
 * @property string $Email
 * @property string $Contrasena
 * @property bool $Estado
 * @property int $RolID
 * @property Carbon|null $UltimoLogin
 * @property string|null $remember_token
 */
class TblUsuario extends Authenticatable
{
    use HasApiTokens, HasFactory;

    protected $table = 'tbl_usuario';
    protected $primaryKey = 'UsuarioID';

    protected $casts = [
        'Estado'      => 'bool',
        'RolID'       => 'int',
        'UltimoLogin' => 'datetime',
    ];

    protected $hidden = [
        'Contrasena',
        'remember_token',
    ];

    protected $fillable = [
        'Nombre',
        'Apellidos',
        'Telefono',
        'Email',
        'Contrasena',
        'Estado',
        'RolID',
        'UltimoLogin',
        'remember_token',
    ];

    public function getAuthPassword(): string
    {
        return $this->Contrasena;
    }

    public function tbl_rol()
    {
        return $this->belongsTo(TblRol::class, 'RolID');
    }
}
