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
 * Class Status
 *
 * @property string $id
 * @property string $code
 * @property string $name
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Collection|Lead[] $leads
 *
 * @package App\Models
 */
class Status extends Model
{
    use SoftDeletes;
	protected $table = 'statuses';
	public $incrementing = false;
    protected $keyType = 'string';

	protected $casts = [
		'id' => 'string'
	];

	protected $fillable = [
		'code',
		'name'
	];

	public function leads()
	{
		return $this->hasMany(Lead::class);
	}
}
