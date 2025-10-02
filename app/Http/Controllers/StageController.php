<?php

namespace App\Http\Controllers;

use App\Models\Stage;
use Illuminate\Http\Request;

class StageController extends Controller
{
    public function index()
    {
        $stages = Stage::all();
        return view('stages.index', compact('stages'));
    }

    public function create()
    {
        return view('stages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'sujet' => 'required|string|max:255',
            'lieu'  => 'required|string|max:255',
        ]);

        Stage::create($request->only(['name','sujet','lieu']));

        return redirect()->route('stages.index')->with('success', 'Stage ajouté avec succès');
    }

    public function edit(Stage $stage)
    {
        return view('stages.edit', compact('stage'));
    }

    public function update(Request $request, Stage $stage)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'sujet' => 'required|string|max:255',
            'lieu'  => 'required|string|max:255',
        ]);

        $stage->update($request->only(['name','sujet','lieu']));

        return redirect()->route('stages.index')->with('success', 'Stage mis à jour avec succès');
    }

    public function destroy(Stage $stage)
    {
        $stage->delete();
        return redirect()->route('stages.index')->with('success', 'Stage supprimé');
    }
}
