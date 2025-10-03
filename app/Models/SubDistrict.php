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
 * Class SubDistrict
 *
 * @property string $id
 * @property string $district_id
 * @property string $code
 * @property string $name
 * @property string $postal_code
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property District $district
 * @property Collection|Customer[] $customers
 *
 * @package App\Models
 */
class SubDistrict extends Model
{
    use SoftDeletes;
	protected $table = 'sub_districts';
	public $incrementing = false;
    protected $keyType = 'string';

	protected $casts = [
		'id' => 'string',
		'district_id' => 'string'
	];

	protected $fillable = [
		'district_id',
		'code',
		'name',
		'postal_code'
	];

	public function district()
	{
		return $this->belongsTo(District::class);
	}

	public function customers()
	{
		return $this->hasMany(Customer::class);
	}
}
