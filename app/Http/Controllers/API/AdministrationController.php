<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Administration;
use Illuminate\Http\Request;

class AdministrationController extends Controller
{
    public function index()
    {
        $administrations = Administration::with('utilisateur')->get();
        return response()->json($administrations);
    }

    public function store(Request $request)
    {
        $request->validate([
            'utilisateur_id' => 'required|exists:utilisateurs,id',
        ]);

        $administration = Administration::create($request->all());
        return response()->json($administration, 201);
    }

    public function show($id)
    {
        $administration = Administration::with('utilisateur')->findOrFail($id);
        return response()->json($administration);
    }

    public function update(Request $request, $id)
    {
        $administration = Administration::findOrFail($id);
        $administration->update($request->all());
        return response()->json($administration);
    }

    public function destroy($id)
    {
        $administration = Administration::findOrFail($id);
        $administration->delete();
        return response()->json(null, 204);
    }
}