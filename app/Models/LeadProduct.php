<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class LeadProduct
 *
 * @property uuid $id
 * @property uuid $lead_id
 * @property uuid $product_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Lead $lead
 * @property Product $product
 *
 * @package App\Models
 */
class LeadProduct extends Model
{
	protected $table = 'lead_product';
	public $incrementing = false;
    protected $keyType = 'string';

	protected $casts = [
		'id' => 'string',
		'lead_id' => 'string',
		'product_id' => 'string'
	];

	protected $fillable = [
		'lead_id',
		'product_id'
	];

	public function lead()
	{
		return $this->belongsTo(Lead::class);
	}

	public function product()
	{
		return $this->belongsTo(Product::class);
	}
}
