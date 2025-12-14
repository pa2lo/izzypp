<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    // fillable cols
	protected $fillable = ['name', 'registration_number', 'is_registered'];

	// cast cols
	protected $casts = [
		'is_registered' => 'boolean'
	];

	// relationships
	public function parts()
	{
		return $this->hasMany(Part::class);
	}
}
