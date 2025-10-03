<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * Class CustomerPhone
 *
 * @property string $id
 * @property string $customer_id
 * @property string $phone_number
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Customer $customer
 *
 * @package App\Models
 */
class CustomerPhone extends Model
{
    use SoftDeletes;
	protected $table = 'customer_phones';
	public $incrementing = false;
    protected $keyType = 'string';

	protected $casts = [
		'id' => 'string',
		'customer_id' => 'string'
	];

	protected $fillable = [
		'customer_id',
		'phone_number'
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

	public function customer()
	{
		return $this->belongsTo(Customer::class);
	}
}
