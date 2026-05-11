<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarImage;
use App\Http\Requests\CarRequest;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{

    public function index()
    {
        $cars = Car::with('images')->get();

        return view('cars.index', compact('cars'));
    }

    public function create()
    {
        return view('cars.create');
    }

    public function store(CarRequest $request)
    {
        $car = Car::create($request->validated());

        if ($request->hasFile('images')) {

            foreach ($request->file('images') as $image) {

                $path = $image->store('cars', 'public');

                CarImage::create([
                    'car_id' => $car->id,
                    'image' => $path
                ]);
            }
        }

        return redirect()
            ->route('cars.index')
            ->with('success', 'Automobilis sėkmingai pridėtas');
    }

    public function edit(Car $car)
    {
        $car->load('images');

        return view('cars.edit', compact('car'));
    }

    public function update(CarRequest $request, Car $car)
    {
        $car->update($request->validated());

        if ($request->hasFile('images')) {

            foreach ($request->file('images') as $image) {

                $path = $image->store('cars', 'public');

                CarImage::create([
                    'car_id' => $car->id,
                    'image' => $path
                ]);
            }
        }

        return redirect()
            ->route('cars.index')
            ->with('success', 'Automobilis sėkmingai atnaujintas');
    }

    public function destroy(Car $car)
    {

        foreach ($car->images as $image) {

            Storage::disk('public')->delete($image->image);
        }

        $car->delete();

        return redirect()
            ->route('cars.index')
            ->with('success', 'Automobilis ištrintas');
    }
}
