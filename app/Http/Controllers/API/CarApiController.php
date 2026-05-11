<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;

class CarApiController extends Controller
{
    public function index()
    {
        return response()->json(
            Car::with('images')->get(),
            200
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'brand' => 'required',
            'model' => 'required',
            'plate_number' => 'required',
            'vin' => 'required',
            'year' => 'required',
            'mileage' => 'required',
            'price' => 'required'

        ]);

        $car = Car::create($request->all());

        return response()->json([
            'message' => 'Automobilis sukurtas',
            'data' => $car
        ], 201);
    }

    public function show(string $id)
    {
        $car = Car::with('images')->find($id);

        if (!$car) {

            return response()->json([
                'message' => 'Automobilis nerastas'
            ], 404);
        }

        return response()->json($car);
    }

    public function update(Request $request, string $id)
    {
        $car = Car::find($id);

        if (!$car) {

            return response()->json([
                'message' => 'Automobilis nerastas'
            ], 404);
        }

        $car->update($request->all());

        return response()->json([
            'message' => 'Automobilis atnaujintas',
            'data' => $car
        ]);
    }

    public function destroy(string $id)
    {
        $car = Car::find($id);

        if (!$car) {

            return response()->json([
                'message' => 'Automobilis nerastas'
            ], 404);
        }

        $car->delete();

        return response()->json([
            'message' => 'Automobilis ištrintas'
        ]);
    }
}
