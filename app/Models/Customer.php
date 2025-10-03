<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * Class Customer
 *
 * @property string $id
 * @property string $name
 * @property string|null $address
 * @property string $province_id
 * @property string $city_id
 * @property string $district_id
 * @property string $sub_district_id
 * @property string|null $postal_code
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Province $province
 * @property City $city
 * @property District $district
 * @property SubDistrict $sub_district
 * @property Collection|CustomerPhone[] $customer_phones
 * @property Collection|Lead[] $leads
 *
 * @package App\Models
 */
class Customer extends Model
{
    use SoftDeletes;
	protected $table = 'customers';
	public $incrementing = false;
    protected $keyType = 'string';

	protected $casts = [
		'id' => 'string',
		'province_id' => 'string',
		'city_id' => 'string',
		'district_id' => 'string',
		'sub_district_id' => 'string'
	];

	protected $fillable = [
		'name',
		'address',
		'province_id',
		'city_id',
		'district_id',
		'sub_district_id',
		'postal_code'
	];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

	public function province()
	{
		return $this->belongsTo(Province::class);
	}

	public function city()
	{
		return $this->belongsTo(City::class);
	}

	public function district()
	{
		return $this->belongsTo(District::class);
	}

	public function sub_district()
	{
		return $this->belongsTo(SubDistrict::class);
	}

	public function customer_phones()
	{
		return $this->hasMany(CustomerPhone::class);
	}

	public function leads()
	{
		return $this->belongsToMany(Lead::class, 'lead_customer')
					->withPivot('id')
					->withTimestamps();
	}
}
