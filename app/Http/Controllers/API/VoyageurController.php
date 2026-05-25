<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Voyageur;
use Illuminate\Http\Request;

class VoyageurController extends Controller
{
    public function index()
    {
        $voyageurs = Voyageur::with('utilisateur', 'reservations')->get();
        return response()->json($voyageurs);
    }

    public function store(Request $request)
    {
        $request->validate([
            'utilisateur_id' => 'required|exists:utilisateurs,id',
        ]);

        $voyageur = Voyageur::create($request->all());
        return response()->json($voyageur, 201);
    }

    public function show($id)
    {
        $voyageur = Voyageur::with('utilisateur', 'reservations')->findOrFail($id);
        return response()->json($voyageur);
    }

    public function update(Request $request, $id)
    {
        $voyageur = Voyageur::findOrFail($id);
        $voyageur->update($request->all());
        return response()->json($voyageur);
    }

    public function destroy($id)
    {
        $voyageur = Voyageur::findOrFail($id);
        $voyageur->delete();
        return response()->json(null, 204);
    }
}