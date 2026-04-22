<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class TblAlmacen
 * 
 * @property int $id
 * @property string|null $codigo
 * @property string $nombre
 * @property string|null $tipo_almacen
 * @property string|null $ubicacion
 * @property float|null $stock_minimo
 * @property float|null $stock_maximo
 * @property bool|null $alerta_stock
 * @property string|null $estado
 * 
 * @property Collection|TblAlmacenMaterial[] $tbl_almacen_materials
 * @property Collection|TblIncidenciaInventario[] $tbl_incidencia_inventarios
 * @property Collection|TblInvMov[] $tbl_inv_movs
 * @property Collection|TblProyecto[] $tbl_proyectos
 * @property Collection|TblTraslado[] $tbl_traslados
 *
 * @package App\Models
 */
class TblAlmacen extends Model
{
    use HasFactory;
	protected $table = 'tbl_almacen';
	public $timestamps = false;

	protected $casts = [
		'stock_minimo' => 'float',
		'stock_maximo' => 'float',
		'alerta_stock' => 'bool'
	];

	protected $fillable = [
		'codigo',
		'nombre',
		'tipo_almacen',
		'ubicacion',
		'stock_minimo',
		'stock_maximo',
		'alerta_stock',
		'estado'
	];

	public function tbl_almacen_materials()
	{
		return $this->hasMany(TblAlmacenMaterial::class, 'almacen_id');
	}

	public function tbl_incidencia_inventarios()
	{
		return $this->hasMany(TblIncidenciaInventario::class, 'almacen_id');
	}

	public function tbl_inv_movs()
	{
		return $this->hasMany(TblInvMov::class, 'almacen_origen_id');
	}

	public function tbl_proyectos()
	{
		return $this->hasMany(TblProyecto::class, 'almacen_id');
	}

	public function tbl_traslados()
	{
		return $this->hasMany(TblTraslado::class, 'almacen_origen_id');
	}
}
