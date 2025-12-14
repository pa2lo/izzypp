<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cars = Car::withCount('parts')->latest()->get();

		return inertia('cars/Index', [
			"cars" => $cars
		]);
    }

	/**
	 * Valudation rules array
	 */
	protected function rules()
	{
		return [
			'name' => 'required|min:3|max:100',
			// 'registration_number' => 'required_if:is_registered,true|max:100'
			'registration_number' => 'exclude_unless:is_registered,true|required|min:3|max:100'
		];
	}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate($this->rules());

		$newCar = Car::create($request->only(['name', 'registration_number', 'is_registered']));

		if (!$newCar->id) return back()->withErrors([
			'custom' => "Unable to create new car"
		]);

		return redirect()->route('cars.show', $newCar->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(Car $car)
    {
		return inertia('cars/Show', [
			'car' => $car,
			'parts' => fn () => $car->parts()->get()
		]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Car $car)
    {
		$request->validate($this->rules());

        $updated = $car->update($request->only(['name', 'registration_number', 'is_registered']));

		if (!$updated) return back()->withErrors([
			'custom' => "Unable to update car details"
		]);

		return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car)
    {
        $deleted = $car->delete();

		return response([
			'success' => $deleted
		]);
    }
}
