<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Part extends Model
{
    // fillable cols
	protected $fillable = ['name', 'serialnumber', 'car_id'];

	// relationships
	function car()
	{
		return $this->belongsTo(Car::class);
	}

	// filtering
	public function scopeFilter($query, $filters = [])
	{
		if(!$filters) return $query;

		$query->when($filters['search'] ?? null, function ($query, $search) {
			$query->where('name', 'like', "%$search%")->orWhere('serialnumber', 'like', "%$search%");
		})->when($filters['car_id'] ?? null, function ($query, $carId) {
			$query->where('car_id', $carId);
		});

		return $query;
	}
}
