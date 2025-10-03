<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * Class Lead
 *
 * @property string $id
 * @property string $code
 * @property string $user_id
 * @property string $status_id
 * @property string $name
 * @property string|null $description
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property User $user
 * @property Status $status
 * @property Collection|Customer[] $customers
 * @property Collection|Product[] $products
 *
 * @package App\Models
 */
class Lead extends Model
{
    use SoftDeletes;
	protected $table = 'leads';
	public $incrementing = false;
    protected $keyType = 'string';

	protected $casts = [
		'id' => 'string',
		'user_id' => 'string',
		'status_id' => 'string'
	];

	protected $fillable = [
		'code',
		'user_id',
		'status_id',
		'name',
		'description'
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

	public function user(): BelongsTo
    {
		return $this->belongsTo(User::class);
	}

	public function status(): BelongsTo
    {
		return $this->belongsTo(Status::class);
	}

	public function customers()
	{
		return $this->belongsToMany(Customer::class, 'lead_customer')
					->withPivot('id')
					->withTimestamps();
	}

	public function products()
	{
		return $this->belongsToMany(Product::class)
					->withPivot('id')
					->withTimestamps();
	}
}
