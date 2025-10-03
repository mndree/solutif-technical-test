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
 * Class District
 *
 * @property string $id
 * @property string $city_id
 * @property string $code
 * @property string $name
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property City $city
 * @property Collection|SubDistrict[] $sub_districts
 * @property Collection|Customer[] $customers
 *
 * @package App\Models
 */
class District extends Model
{
    use SoftDeletes;
	protected $table = 'districts';
	public $incrementing = false;
    protected $keyType = 'string';

	protected $casts = [
		'id' => 'string',
		'city_id' => 'string'
	];

	protected $fillable = [
		'city_id',
		'code',
		'name'
	];

	public function city()
	{
		return $this->belongsTo(City::class);
	}

	public function sub_districts()
	{
		return $this->hasMany(SubDistrict::class);
	}

	public function customers()
	{
		return $this->hasMany(Customer::class);
	}
}
