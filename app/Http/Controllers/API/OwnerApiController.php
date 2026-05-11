<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use Illuminate\Http\Request;

class OwnerApiController extends Controller
{
    public function index()
    {
        return response()->json(
            Owner::all(),
            200
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'name' => 'required|min:2|max:50',
            'surname' => 'required|min:2|max:50',
            'phone' => 'required|min:5|max:20',

        ]);

        $owner = Owner::create([

            'name' => $request->name,
            'surname' => $request->surname,
            'phone' => $request->phone,
            'user_id' => 1

        ]);

        return response()->json([
            'message' => 'Savininkas sukurtas',
            'data' => $owner
        ], 201);
    }

    public function show(string $id)
    {
        $owner = Owner::find($id);

        if (!$owner) {

            return response()->json([
                'message' => 'Savininkas nerastas'
            ], 404);
        }

        return response()->json($owner);
    }

    public function update(Request $request, string $id)
    {
        $owner = Owner::find($id);

        if (!$owner) {

            return response()->json([
                'message' => 'Savininkas nerastas'
            ], 404);
        }

        $owner->update($request->all());

        return response()->json([
            'message' => 'Savininkas atnaujintas',
            'data' => $owner
        ]);
    }

    public function destroy(string $id)
    {
        $owner = Owner::find($id);

        if (!$owner) {

            return response()->json([
                'message' => 'Savininkas nerastas'
            ], 404);
        }

        $owner->delete();

        return response()->json([
            'message' => 'Savininkas ištrintas'
        ]);
    }
}
