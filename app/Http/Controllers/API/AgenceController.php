<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Agence;
use Illuminate\Http\Request;

class AgenceController extends Controller
{
    public function index()
    {
        $agences = Agence::all();
        return response()->json($agences);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_agence' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
            'adresse' => 'required|string',
            'telephone' => 'required|string',
        ]);

        $agence = Agence::create($request->all());
        return response()->json($agence, 201);
    }

    public function show($id)
    {
        $agence = Agence::findOrFail($id);
        return response()->json($agence);
    }

    public function update(Request $request, $id)
    {
        $agence = Agence::findOrFail($id);
        $request->validate([
            'nom_agence' => 'sometimes|string|max:255',
            'ville' => 'sometimes|string|max:255',
            'adresse' => 'sometimes|string',
            'telephone' => 'sometimes|string',
        ]);
        $agence->update($request->all());
        return response()->json($agence);
    }

    public function destroy($id)
    {
        $agence = Agence::findOrFail($id);
        $agence->delete();
        return response()->json(null, 204);
    }
}