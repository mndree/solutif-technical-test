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
 * Class Province
 *
 * @property string $id
 * @property string $code
 * @property string $name
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Collection|City[] $cities
 * @property Collection|Customer[] $customers
 *
 * @package App\Models
 */
class Province extends Model
{
    use SoftDeletes;
	protected $table = 'provinces';
	public $incrementing = false;
    protected $keyType = 'string';

	protected $casts = [
		'id' => 'string'
	];

	protected $fillable = [
		'code',
		'name'
	];

	public function cities()
	{
		return $this->hasMany(City::class);
	}

	public function customers()
	{
		return $this->hasMany(Customer::class);
	}
}
