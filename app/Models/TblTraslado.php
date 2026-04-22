<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class TblTraslado
 * 
 * @property int $id
 * @property int $soli_mat_pend_id
 * @property int $chofer_id
 * @property int $almacen_origen_id
 * @property int $almacen_destino_id
 * @property Carbon $fecha_salida
 * @property Carbon|null $fecha_llegada
 * @property string $estado
 * 
 * @property TblAlmacen $tbl_almacen
 * @property TblEmpleado $tbl_empleado
 * @property TblSoliMatPend $tbl_soli_mat_pend
 *
 * @package App\Models
 */
class TblTraslado extends Model
{
    use HasFactory;
	protected $table = 'tbl_traslado';
	public $timestamps = false;

	protected $casts = [
		'soli_mat_pend_id' => 'int',
		'chofer_id' => 'int',
		'almacen_origen_id' => 'int',
		'almacen_destino_id' => 'int',
		'fecha_salida' => 'datetime',
		'fecha_llegada' => 'datetime'
	];

	protected $fillable = [
		'soli_mat_pend_id',
		'chofer_id',
		'almacen_origen_id',
		'almacen_destino_id',
		'fecha_salida',
		'fecha_llegada',
		'estado'
	];

	public function tbl_almacen()
	{
		return $this->belongsTo(TblAlmacen::class, 'almacen_origen_id');
	}

	public function tbl_empleado()
	{
		return $this->belongsTo(TblEmpleado::class, 'chofer_id');
	}

	public function tbl_soli_mat_pend()
	{
		return $this->belongsTo(TblSoliMatPend::class, 'soli_mat_pend_id');
	}
}
