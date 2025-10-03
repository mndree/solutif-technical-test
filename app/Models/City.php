<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class City
 *
 * @property string $id
 * @property string $province_id
 * @property string $code
 * @property string $name
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Province $province
 * @property Collection|District[] $districts
 * @property Collection|Customer[] $customers
 *
 * @package App\Models
 */
class City extends Model
{
    use SoftDeletes;
	protected $table = 'cities';
	public $incrementing = false;
    protected $keyType = 'string';

	protected $casts = [
		'province_id' => 'string'
	];

	protected $fillable = [
		'province_id',
		'code',
		'name'
	];

	public function province()
	{
		return $this->belongsTo(Province::class);
	}

	public function districts()
	{
		return $this->hasMany(District::class);
	}

	public function customers()
	{
		return $this->hasMany(Customer::class);
	}
}
