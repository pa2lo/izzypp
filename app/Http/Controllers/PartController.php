<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\Car;
use Illuminate\Http\Request;

class PartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return inertia('parts/Index', [
			'filters' => $request->only('search', 'car_id'),
			'parts' => fn() => Part::filter($request->only('search', 'car_id'))->latest()->paginate(30)->withQueryString(),
			'cars' => fn() => Car::get(['id', 'name', 'registration_number'])
		]);
    }

	/**
	 * Valudation rules array
	 */
	protected function rules()
	{
		return [
			'name' => 'required|min:3|max:100',
			'serialnumber' => 'required|min:3|max:100',
			'car_id' => 'required'
		];
	}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate($this->rules());

		$newPart = Part::create($request->only(['name', 'serialnumber', 'car_id']));

		if (!$newPart->id) return back()->withErrors([
			'custom' => "Unable to create new part"
		]);

		return back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Part $part)
    {
         $request->validate($this->rules());

		 $updated = $part->update($request->only(['name', 'serialnumber', 'car_id']));

		if (!$updated) return back()->withErrors([
			'custom' => "Unable to update part details"
		]);

		return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Part $part)
    {
		$deleted = $part->delete();

		return response([
			'success' => $deleted
		]);
    }
}
