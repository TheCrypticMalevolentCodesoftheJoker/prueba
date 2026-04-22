<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class TblInvMovDet
 * 
 * @property int $id
 * @property int $inv_mov_id
 * @property int $material_id
 * @property float $cantidad
 * 
 * @property TblInvMov $tbl_inv_mov
 * @property TblMaterial $tbl_material
 *
 * @package App\Models
 */
class TblInvMovDet extends Model
{
    use HasFactory;
	protected $table = 'tbl_inv_mov_det';
	public $timestamps = false;

	protected $casts = [
		'inv_mov_id' => 'int',
		'material_id' => 'int',
		'cantidad' => 'float'
	];

	protected $fillable = [
		'inv_mov_id',
		'material_id',
		'cantidad'
	];

	public function tbl_inv_mov()
	{
		return $this->belongsTo(TblInvMov::class, 'inv_mov_id');
	}

	public function tbl_material()
	{
		return $this->belongsTo(TblMaterial::class, 'material_id');
	}
}
