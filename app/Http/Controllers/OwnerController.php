<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function index()
    {
        if (
            auth()->user()->role === 'admin' ||
            auth()->user()->role === 'reader'
        ) {

            $owners = Owner::all();
        }

        else {

            $owners = Owner::where(
                'user_id',
                auth()->id()
            )->get();
        }

        return view('owners.index', compact('owners'));
    }

    public function create()
    {
        return view('owners.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'name' => 'required|min:2|max:50',
            'surname' => 'required|min:2|max:50',
            'phone' => 'required|min:5|max:20',

        ]);

        Owner::create([

            'name' => $request->name,
            'surname' => $request->surname,
            'phone' => $request->phone,

            'user_id' => auth()->id()

        ]);

        return redirect()
            ->route('owners.index')
            ->with('success', 'Savininkas sukurtas');
    }

    public function show(Owner $owner)
    {
        $this->authorize('view', $owner);

        return view('owners.show', compact('owner'));
    }

    public function edit(Owner $owner)
    {
        $this->authorize('update', $owner);

        return view('owners.edit', compact('owner'));
    }

    public function update(Request $request, Owner $owner)
    {
        $this->authorize('update', $owner);

        $request->validate([

            'name' => 'required|min:2|max:50',
            'surname' => 'required|min:2|max:50',
            'phone' => 'required|min:5|max:20',

        ]);

        $owner->update([

            'name' => $request->name,
            'surname' => $request->surname,
            'phone' => $request->phone,

        ]);

        return redirect()
            ->route('owners.index')
            ->with('success', 'Savininkas atnaujintas');
    }

    public function destroy(Owner $owner)
    {
        $this->authorize('delete', $owner);

        $owner->delete();

        return redirect()
            ->route('owners.index')
            ->with('success', 'Savininkas ištrintas');
    }
}
