<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Class LeadCustomer
 *
 * @property string $id
 * @property string $customer_id
 * @property string $lead_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Customer $customer
 * @property Lead $lead
 *
 * @package App\Models
 */
class LeadCustomer extends Model
{
	protected $table = 'lead_customer';
	public $incrementing = false;
    protected $keyType = 'string';

	protected $casts = [
		'id' => 'string',
		'customer_id' => 'string',
		'lead_id' => 'string'
	];

	protected $fillable = [
		'customer_id',
		'lead_id'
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

	public function lead()
	{
		return $this->belongsTo(Lead::class);
	}
}
