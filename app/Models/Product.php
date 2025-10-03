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
 * Class Product
 *
 * @property string $id
 * @property string $code
 * @property string $name
 * @property float $price
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Collection|Lead[] $leads
 *
 * @package App\Models
 */
class Product extends Model
{
    use SoftDeletes;
	protected $table = 'products';
	public $incrementing = false;
    protected $keyType = 'string';

	protected $casts = [
		'id' => 'string',
		'price' => 'float'
	];

	protected $fillable = [
		'code',
		'name',
		'price'
	];

	public function leads()
	{
		return $this->belongsToMany(Lead::class)
					->withPivot('id')
					->withTimestamps();
	}
}
